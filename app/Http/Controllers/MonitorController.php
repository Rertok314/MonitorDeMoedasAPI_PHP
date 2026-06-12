<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Historico;
use App\Services\ExchangeRate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MonitorController extends Controller {
    
    // --- AUTENTICAÇÃO ---
    public function login(Request $request) {
        if ($request->isMethod('post')) {
            $user = User::where('email', $request->email)->first();

            // Hash::check compara a senha digitada com o Hash que está no banco
            if ($user && Hash::check($request->senha, $user->senha)) {
                Auth::login($user); 
                return redirect('/dashboard'); 
            } else {
                // Se falhar aqui, é porque o e-mail não existe ou a senha está errada
                return back()->withErrors(['email' => 'Credenciais inválidas.']);
            }
        }
        return view('login');
    }

    public function cadastrar(Request $request) {
        if ($request->isMethod('post')) {
            $dados = $request->all();
            $dados['senha'] = Hash::make($request->senha);
            
            $user = User::create($dados);
            
            Auth::login($user); 
            return redirect('/dashboard');
        }
        return view('cadastro');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // --- FUNCIONALIDADES DO SISTEMA ---
    public function dashboard() {
        // Busca o histórico do usuário logado
        $historico = Historico::where('user_id', Auth::id())->orderBy('id', 'desc')->get();
        return view('dashboard', compact('historico'));
    }

    public function pesquisar(Request $request, ExchangeRate $api) {
        $origem = strtoupper($request->origem);
        $destino = strtoupper($request->destino);
        
        $taxa = $api->consultarTaxa($origem, $destino);

        if ($taxa) {
            // Salva a auditoria no banco de dados
            Historico::create([
                'user_id' => Auth::id(),
                'moeda_origem' => $origem,
                'moeda_destino' => $destino,
                'valor_taxa' => $taxa,
                'data_consulta' => now(), // Pega a data e hora atual do sistema
            ]);
        }

        return redirect('/dashboard');
    }
}