<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Proyecto extends Model {
 protected $table='proyectos';
 protected $primaryKey='Id';
 public $timestamps=false;
 protected $fillable=['NombreProyecto','fuenteFondos','MontoPlanificado','MontoPatrocinado','MontoFondosPropios'];
 protected $casts=['MontoPlanificado'=>'decimal:2','MontoPatrocinado'=>'decimal:2','MontoFondosPropios'=>'decimal:2'];
}
