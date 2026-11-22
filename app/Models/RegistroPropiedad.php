<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Database;

final class RegistroPropiedad
{
    public const EN_LINEA = 'en_linea';
    public const DESCARTADA = 'descartada';

    public static function listar(string $estado, string $busqueda = ''): array
    {
        [$filtro, $params] = self::filtroBusqueda($busqueda);
        $sql = 'SELECT p.id_propiedad, p.direccion, p.precio_lista, p.habitaciones, p.banos, p.sqft, p.tipo_remodelacion, p.fecha_registro, '
            . 'u.nombre AS registrado_por, (SELECT i.ruta FROM propiedad_imagen i WHERE i.id_propiedad=p.id_propiedad ORDER BY i.orden,i.id_imagen LIMIT 1) AS portada '
            . 'FROM propiedad p INNER JOIN usuario u ON u.id_usuario = p.id_usuario_registro '
            . 'WHERE p.estado_listado = :estado' . $filtro
            . ' ORDER BY p.fecha_registro DESC, p.id_propiedad DESC LIMIT 250';
        $st = Database::conexion()->prepare($sql);
        $st->execute(['estado' => $estado] + $params);
        return $st->fetchAll();
    }
    public static function contarCoincidencias(string $estado, string $busqueda): int
    {
        [$filtro, $params] = self::filtroBusqueda($busqueda);
        $st = Database::conexion()->prepare('SELECT COUNT(*) FROM propiedad p WHERE p.estado_listado=:estado' . $filtro);
        $st->execute(['estado'=>$estado] + $params);
        return (int) $st->fetchColumn();
    }
    public static function totales(): array
    {
        $tot = [self::EN_LINEA => 0, self::DESCARTADA => 0];
        $filas = Database::conexion()->query('SELECT estado_listado, COUNT(*) AS n FROM propiedad GROUP BY estado_listado')->fetchAll();
        foreach ($filas as $f) $tot[$f['estado_listado']] = (int) $f['n'];
        return $tot;
    }
    public static function cambiarEstado(int $id, string $estado): bool
    {
        $st = Database::conexion()->prepare('UPDATE propiedad SET estado_listado=:estado WHERE id_propiedad=:id AND estado_listado<>:actual');
        $st->execute(['estado'=>$estado,'actual'=>$estado,'id'=>$id]);
        return $st->rowCount() > 0;
    }
    public static function buscarPorDireccion(string $direccion): ?array
    {
        $st = Database::conexion()->prepare("SELECT id_propiedad, direccion, estado_listado FROM propiedad WHERE direccion_normalizada = LOWER(TRIM(REGEXP_REPLACE(REGEXP_REPLACE(:direccion, '[^A-Za-z0-9 ]', ''), ' +', ' '))) LIMIT 1");
        $st->execute(['direccion'=>$direccion]);
        $fila = $st->fetch();
        return $fila ?: null;
    }
    public static function estadoPorDireccion(string $direccion): ?string
    {
        return self::buscarPorDireccion($direccion)['estado_listado'] ?? null;
    }
    public static function crear(array $d): int
    {
        $sql = 'INSERT INTO propiedad (direccion, precio_lista, habitaciones, banos, garaje, sqft, taxes_anuales, ultimo_valor_compra, fecha_listado, tipo_remodelacion, descripcion, id_usuario_registro) VALUES (:direccion, :precio_lista, :habitaciones, :banos, :garaje, :sqft, :taxes_anuales, :ultimo_valor_compra, :fecha_listado, :tipo_remodelacion, :descripcion, :id_usuario_registro)';
        Database::conexion()->prepare($sql)->execute($d);
        return (int) Database::conexion()->lastInsertId();
    }
    public static function registrarImagen(int $id, string $ruta, string $nombre, int $orden): void
    {
        $st = Database::conexion()->prepare('INSERT INTO propiedad_imagen (id_propiedad,ruta,nombre_original,orden) VALUES (:id,:ruta,:nombre,:orden)');
        $st->execute(['id'=>$id,'ruta'=>$ruta,'nombre'=>$nombre,'orden'=>$orden]);
    }
    public static function obtener(int $id): ?array
    {
        $st = Database::conexion()->prepare('SELECT p.*,u.nombre AS registrado_por FROM propiedad p JOIN usuario u ON u.id_usuario=p.id_usuario_registro WHERE p.id_propiedad=:id LIMIT 1');
        $st->execute(['id'=>$id]);
        return $st->fetch() ?: null;
    }
    public static function imagenes(int $id): array
    {
        $st = Database::conexion()->prepare('SELECT id_imagen,ruta,nombre_original FROM propiedad_imagen WHERE id_propiedad=:id ORDER BY orden,id_imagen');
        $st->execute(['id'=>$id]);
        return $st->fetchAll();
    }
    private static function filtroBusqueda(string $busqueda): array
    {
        $busqueda = trim($busqueda);
        if ($busqueda === '') return ['', []];
        $normal = trim((string) preg_replace('/ +/', ' ', (string) preg_replace('/[^a-z0-9 ]/', '', mb_strtolower($busqueda))));
        $literal = '%' . addcslashes($busqueda, '\\%_') . '%';
        $limpio = '%' . addcslashes($normal !== '' ? $normal : $busqueda, '\\%_') . '%';
        return [' AND (p.direccion LIKE :q1 OR p.direccion_normalizada LIKE :q2)', ['q1'=>$literal, 'q2'=>$limpio]];
    }
}
