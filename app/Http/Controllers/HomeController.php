<?php 
 
namespace App\Http\Controllers; 
 
use Illuminate\Http\Request; 
 
class HomeController extends Controller 
{ 
    public function index() 
    { 
       // $data = [
         //   'nama' => 'Budi',
         //   'pekerjaan' =>'Developer',
       // ];
        $nama = "Teddy";
$pekerjaan = "programmer";
return view('home', compact('nama', 'pekerjaan'));


        return view('home')->with($data); 
    } 
    public function contact() 
 

    { 
        return view('contact'); 
    } 
}

