<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\View;
use App\Models\RegistroPropiedad;
use PDOException;

final class PropiedadesController
{
    public function index(): void { $this->listado(RegistroPropiedad::EN_LINEA); }
    public function descartadas(): void { $this->listado(RegistroPropiedad::DESCARTADA); }

    public function nueva(): void
    {
        $viejo = $_SESSION['_viejo_propiedad'] ?? [];
        unset($_SESSION['_viejo_propiedad']);
        View::mostrar('propiedades/nueva', ['titulo'=>'Agregar propiedad', 'viejo'=>is_array($viejo)?$viejo:[], 'totales'=>RegistroPropiedad::totales(), 'seccion'=>'nueva']);
    }

    /** Verificación previa al paso 2. El índice UNIQUE se vuelve a validar al guardar. */
    public function verificarDireccion(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        $direccion = trim((string) ($_GET['direccion'] ?? ''));
        if (mb_strlen($direccion) < 8 || mb_strlen($direccion) > 150) {
            http_response_code(422);
            echo json_encode(['error'=>'Escribe la dirección completa (8 a 150 caracteres).'], JSON_UNESCAPED_UNICODE);
            return;
        }
        $encontrada = RegistroPropiedad::buscarPorDireccion($direccion);
        echo json_encode(['duplicada'=>$encontrada !== null, 'estado'=>$encontrada['estado_listado'] ?? null, 'direccion'=>$encontrada['direccion'] ?? null, 'id'=>$encontrada['id_propiedad'] ?? null], JSON_UNESCAPED_UNICODE);
    }

    public function detalle(): void
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1 || !($propiedad=RegistroPropiedad::obtener((int) $id))) {
            flash('error', 'No encontramos esa propiedad.');
            redirigir('propiedades');
        }
        View::mostrar('propiedades/detalle', ['titulo'=>'Detalle de propiedad', 'propiedad'=>$propiedad, 'totales'=>RegistroPropiedad::totales(), 'seccion'=>$propiedad['estado_listado']]);
    }

    public function crear(): void
    {
        $campos = ['direccion','precio_lista','habitaciones','banos','garaje','sqft','taxes_anuales','ultimo_valor_compra','fecha_listado','tipo_remodelacion','descripcion'];
        $datos=[];
        foreach ($campos as $campo) $datos[$campo]=trim((string)($_POST[$campo]??''));
        if (mb_strlen($datos['direccion']) < 8 || mb_strlen($datos['direccion']) > 150) $this->rechazar('Escribe una dirección completa (8 a 150 caracteres).',$datos);
        $duplicada = RegistroPropiedad::buscarPorDireccion($datos['direccion']);
        if ($duplicada !== null) {
            $donde=$duplicada['estado_listado'] === RegistroPropiedad::DESCARTADA ? 'Descartadas' : 'En línea';
            $this->rechazar('Esta propiedad ya está registrada en '.$donde.'. No puede guardarse dos veces.',$datos);
        }
        foreach (['precio_lista','habitaciones','sqft','taxes_anuales','ultimo_valor_compra'] as $campo) {
            if ($datos[$campo]!=='' && (!ctype_digit($datos[$campo]) || (float)$datos[$campo]>4294967295)) $this->rechazar('Revisa los campos numéricos. Usa números sin signos ni comas.',$datos);
        }
        if ($datos['precio_lista']==='' || (int)$datos['precio_lista']<1 || ($datos['habitaciones']!==''&&(int)$datos['habitaciones']>255)) $this->rechazar('Precio obligatorio mayor que cero; habitaciones entre 0 y 255.',$datos);
        if ($datos['banos']!=='' && (!preg_match('/^\d{1,2}(\.\d)?$/',$datos['banos']) || (float)$datos['banos']>99.9)) $this->rechazar('Los baños deben indicarse como 1, 1.5, 2, etc.',$datos);
        if (!in_array($datos['garaje'],['si','no','no_se'],true) || !in_array($datos['tipo_remodelacion'],['','liviana','mediana','pesada'],true)) $this->rechazar('Selecciona un garaje y remodelación válidos.',$datos);
        if ($datos['fecha_listado']!=='') {
            $fecha=\DateTimeImmutable::createFromFormat('!Y-m-d',$datos['fecha_listado']);
            if (!$fecha || $fecha->format('Y-m-d')!==$datos['fecha_listado']) $this->rechazar('Fecha de listado inválida.',$datos);
        }
        if (mb_strlen($datos['descripcion'])>10000) $this->rechazar('La descripción no debe exceder 10.000 caracteres.',$datos);
        $original=$datos;
        foreach (['habitaciones','banos','sqft','taxes_anuales','ultimo_valor_compra','fecha_listado','tipo_remodelacion','descripcion'] as $campo) {
            if ($datos[$campo]==='') $datos[$campo]=null;
        }
        $datos['id_usuario_registro']=(int)(usuario_actual()['id'] ?? 0);
        try {
            $id = RegistroPropiedad::crear($datos);
        } catch (PDOException $e) {
            if ((string)$e->getCode()==='23000') {
                $donde=RegistroPropiedad::estadoPorDireccion($original['direccion'])===RegistroPropiedad::DESCARTADA ? 'Descartadas' : 'En línea';
                $this->rechazar('Esta propiedad ya existe en '.$donde.'.',$original);
            }
            registrar_log('ERROR', 'Crear propiedad: '.$e->getMessage());
            $this->rechazar('No fue posible guardar la propiedad. Revisa los datos e inténtalo de nuevo.',$original);
        }
        flash('exito','Propiedad guardada correctamente.');
        redirigir('propiedades/detalle?id='.$id);
    }

    public function descartar(): void { $this->mover(RegistroPropiedad::DESCARTADA,'La propiedad pasó a Descartadas.','propiedades'); }
    public function restaurar(): void { $this->mover(RegistroPropiedad::EN_LINEA,'La propiedad volvió a En línea.','propiedades/descartadas'); }
    private function listado(string $estado): void
    {
        $busqueda=mb_substr(trim((string)($_GET['q']??'')),0,100);
        $otro=$estado===RegistroPropiedad::EN_LINEA?RegistroPropiedad::DESCARTADA:RegistroPropiedad::EN_LINEA;
        View::mostrar('propiedades/index',[
            'titulo'=>$estado===RegistroPropiedad::EN_LINEA?'Propiedades en línea':'Propiedades descartadas',
            'estado'=>$estado,'seccion'=>$estado,'busqueda'=>$busqueda,
            'propiedades'=>RegistroPropiedad::listar($estado,$busqueda),
            'totales'=>RegistroPropiedad::totales(),
            'enElOtro'=>$busqueda!==''?RegistroPropiedad::contarCoincidencias($otro,$busqueda):0
        ]);
    }
    private function mover(string $estado,string $mensaje,string $ruta): never
    {
        $id=(string)($_POST['id']??'');
        $busqueda=mb_substr(trim((string)($_POST['q']??'')),0,100);
        if (!ctype_digit($id)||(int)$id<1) flash('error','Propiedad no válida.');
        elseif (RegistroPropiedad::cambiarEstado((int)$id,$estado)) flash('exito',$mensaje);
        else flash('aviso','La propiedad ya estaba en ese listado o no existe.');
        redirigir($ruta.($busqueda!==''?'?q='.rawurlencode($busqueda):''));
    }
    private function rechazar(string $mensaje,array $datos): never
    {
        $_SESSION['_viejo_propiedad']=$datos;
        flash('error',$mensaje);
        redirigir('propiedades/nueva');
    }
}
