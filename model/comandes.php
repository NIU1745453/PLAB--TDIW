<?php
require_once __DIR__ . '/connectaBd.php';

function crear_comanda($id_user, $carrito) {
    $conn = connectaBd();
    if (!$carrito) return false;

    if (!pg_query($conn, 'BEGIN')) return false;
    $res = pg_query_params($conn,
        'INSERT INTO comanda (id_user, data_creacio) VALUES ($1, CURRENT_DATE) RETURNING id_comanda',
        [$id_user]);
    if (!$res) { pg_query($conn, 'ROLLBACK'); return false; }

    $fila = pg_fetch_assoc($res);
    $id_comanda = $fila['id_comanda'];

    foreach ($carrito as $id_producte => $quantitat) {
        $quantitat = filter_var($quantitat, FILTER_VALIDATE_INT);
        $id_producte = filter_var($id_producte, FILTER_VALIDATE_INT);
        if (!$id_producte || !$quantitat || $quantitat < 1) {
            pg_query($conn, 'ROLLBACK'); return false;
        }
        $insert = pg_query_params($conn,
            'INSERT INTO linia_comanda (id_producte, id_comanda, quantitat)
             SELECT id_producte, $2, $3 FROM producte
             WHERE id_producte = $1 AND actiu = TRUE',
            [$id_producte, $id_comanda, $quantitat]);
        if (!$insert || pg_affected_rows($insert) !== 1) {
            pg_query($conn, 'ROLLBACK'); return false;
        }
    }

    if (!pg_query($conn, 'COMMIT')) { pg_query($conn, 'ROLLBACK'); return false; }
    return $id_comanda;
}

function get_comandes_usuari($id_user) {
    $conn = connectaBd();
    $sql = 'SELECT c.id_comanda, c.data_creacio, p.id_producte, p.nom, p.imatge,
                   p.preu, lc.quantitat, (p.preu * lc.quantitat) AS subtotal
            FROM comanda c
            JOIN linia_comanda lc ON lc.id_comanda = c.id_comanda
            JOIN producte p ON p.id_producte = lc.id_producte
            WHERE c.id_user = $1
            ORDER BY c.data_creacio DESC, c.id_comanda DESC';
    $result = pg_query_params($conn, $sql, [$id_user]);
    return $result ? (pg_fetch_all($result) ?: []) : [];
}
