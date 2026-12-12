<?php
namespace App\Http\Controllers;
use App\Models\Proyecto;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class ProyectoController {
 public function index(){return view('proyectos.index',['proyectos'=>Proyecto::orderBy('Id')->get()]);}
 public function create(){return view('proyectos.form',['proyecto'=>new Proyecto]);}
 public function store(Request $request){Proyecto::create($this->datos($request));return redirect()->route('proyectos.index')->with('mensaje','Proyecto registrado.');}
 public function edit(Proyecto $proyecto){return view('proyectos.form',compact('proyecto'));}
 public function update(Request $request,Proyecto $proyecto){$proyecto->update($this->datos($request));return redirect()->route('proyectos.index')->with('mensaje','Proyecto actualizado.');}
 public function destroy(Proyecto $proyecto){$proyecto->delete();return redirect()->route('proyectos.index')->with('mensaje','Proyecto eliminado.');}
 public function pdf(){return Pdf::loadView('proyectos.pdf',['proyectos'=>Proyecto::orderBy('Id')->get(),'fecha'=>now('America/El_Salvador')->format('d/m/Y')])->setPaper('a4','landscape')->download('informe-proyectos.pdf');}
 private function datos(Request $request): array {return $request->validate([
 'NombreProyecto'=>'required|string|max:255','fuenteFondos'=>'required|string|max:255',
 'MontoPlanificado'=>'required|numeric|min:0|max:9999999999.99|decimal:0,2',
 'MontoPatrocinado'=>'required|numeric|min:0|max:9999999999.99|decimal:0,2',
 'MontoFondosPropios'=>'required|numeric|min:0|max:9999999999.99|decimal:0,2']);}
}
