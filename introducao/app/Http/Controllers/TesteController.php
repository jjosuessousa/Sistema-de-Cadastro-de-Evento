<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Teste;

class TesteController extends Controller
{
    //

 public function contato() {
      $teste = Teste::all();

      return view('contato',['teste' => $teste]);  

}


}