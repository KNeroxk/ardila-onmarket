<?php
declare(strict_types=1);
namespace App\Models;

use App\Core\Database;
use PDO;

/** Datos de renta registrados manualmente, separados de la ficha de venta. */
final class RentaPropiedad
{
    public static function validar(array $post): array
    {
        $tipo = trim((string)($post['tipo_propiedad'] ?? ''));
        $tipos = ['single_family'=>1,'duplex'=>2,'triplex'=>3,'fourplex'=>4,'multifamily'=>null];
        if (!array_key_exists($tipo, $tipos)) throw new \InvalidArgumentException('Elige el tipo de propiedad.');
        $unidades = filter_var($post['numero_unidades'] ?? null, FILTER_VALIDATE_INT);
        if ($tipo !== 'multifamily') $unidades = $tipos[$tipo];
        elseif (!$unidades || $unidades < 5 || $unidades > 100) throw new \InvalidArgumentException('Multifamily debe tener entre 5 y 100 unidades.');
        $modo = trim((string)($post['modalidad_renta'] ?? ''));
        if (!in_array($modo,['iguales','diferentes'],true)) throw new \InvalidArgumentException('Selecciona rentas iguales o diferentes.');
        $factorRaw = trim((string)($post['factor_renta'] ?? '0.015'));
        if (!preg_match('/^0\.\d{1,5}$/D',$factorRaw)) throw new \InvalidArgumentException('El factor debe ser decimal, por ejemplo 0.015.');
        $factor = (float)$factorRaw;
        if ($factor < 0.001 || $factor > 0.1) throw new \InvalidArgumentException('El factor debe estar entre 0.001 y 0.1.');
        $validaMonto = static function ($valor): string {
            if (!is_scalar($valor) || !preg_match('/^\d{1,9}(?:\.\d{1,2})?$/D', trim((string)$valor))) {
                throw new \InvalidArgumentException('Cada renta debe ser un monto mensual positivo en USD, sin comas.');
            }
            $n = (float)$valor;
            if ($n <= 0) throw new \InvalidArgumentException('La renta mensual debe ser mayor que cero.');
            return number_format($n,2,'.','');
        };
        if ($modo === 'iguales') {
            $mensual = $validaMonto($post['renta_igual'] ?? null);
            $rentas = array_fill(0,$unidades,$mensual);
        } else {
            $entradas = $post['renta_unidad'] ?? null;
            if (!is_array($entradas) || count($entradas) !== $unidades) {
                throw new \InvalidArgumentException('Debes indicar la renta de cada una de las '.$unidades.' unidades.');
            }
            $rentas = array_map($validaMonto,array_values($entradas));
        }
        return ['tipo'=>$tipo,'unidades'=>$unidades,'modo'=>$modo,'factor'=>$factorRaw,'rentas'=>$rentas];
    }

    /** Se invoca dentro de la transacción existente para guardar todo o nada. */
    public static function guardar(PDO $db,int $id,array $datos): void
    {
        $sql='INSERT INTO propiedad_renta_config (id_propiedad,tipo_propiedad,numero_unidades,modalidad,factor_renta) VALUES (:id,:tipo,:unidades,:modalidad,:factor) ON DUPLICATE KEY UPDATE tipo_propiedad=VALUES(tipo_propiedad),numero_unidades=VALUES(numero_unidades),modalidad=VALUES(modalidad),factor_renta=VALUES(factor_renta)';
        $db->prepare($sql)->execute(['id'=>$id,'tipo'=>$datos['tipo'],'unidades'=>$datos['unidades'],'modalidad'=>$datos['modo'],'factor'=>$datos['factor']]);
        $db->prepare('DELETE FROM propiedad_renta_unidad WHERE id_propiedad=:id')->execute(['id'=>$id]);
        $insert=$db->prepare('INSERT INTO propiedad_renta_unidad(id_propiedad,numero_unidad,renta_mensual) VALUES (:id,:unidad,:renta)');
        foreach ($datos['rentas'] as $i=>$renta) {
            $insert->execute(['id'=>$id,'unidad'=>$i+1,'renta'=>$renta]);
        }
    }

    public static function reemplazar(int $id,array $datos): void
    {
        $db=Database::conexion();
        $db->beginTransaction();
        try { self::guardar($db,$id,$datos); $db->commit(); }
        catch (\Throwable $e) { if ($db->inTransaction()) $db->rollBack(); throw $e; }
    }

    public static function obtener(int $id): ?array
    {
        $db=Database::conexion();
        $st=$db->prepare('SELECT tipo_propiedad,numero_unidades,modalidad,factor_renta FROM propiedad_renta_config WHERE id_propiedad=:id');
        $st->execute(['id'=>$id]);
        $config=$st->fetch(PDO::FETCH_ASSOC);
        if (!$config) return null;
        $st=$db->prepare('SELECT numero_unidad,renta_mensual FROM propiedad_renta_unidad WHERE id_propiedad=:id ORDER BY numero_unidad');
        $st->execute(['id'=>$id]);
        $config['rentas']=$st->fetchAll(PDO::FETCH_ASSOC);
        $config['total_mensual']=array_sum(array_map(static fn($r)=>(float)$r['renta_mensual'],$config['rentas']));
        $factor=(float)$config['factor_renta'];
        $config['valor_renta']=$factor>0 ? $config['total_mensual']/$factor : null;
        return $config;
    }
}
