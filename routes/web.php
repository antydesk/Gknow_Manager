<?php

use App\Filament\Pages\Gorun;
use Illuminate\Http\Request;
use App\Filament\Resources\TicketResource;
use App\Models\Ticket;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::redirect('/', '/admin');
Route::redirect('/login', '/admin/login');
Route::redirect('/register', '/admin/register');


//Route::get('/tickets/{record}/view', [TicketController::class, 'show'])
//    ->name('filament.resources.tickets.view');

//
//Route::get('/tickets/{ticket}', function (Ticket $ticket) {
//    return view('filament-kanban::kanban-board', ['ticket' => $ticket]);
//})->name('view-ticket');


// Определите маршрут в вашем файле маршрутов (например, web.php)
Route::get('/tickets/share/{ticket:code}', function (Ticket $ticket) {
    // Перенаправляем на URL просмотра тикета
    return redirect()->to(TicketResource::getUrl('view', ['record' => $ticket->getKey()]));
})->name('tickets.share');


Route::get('/projects/{project}', function (\App\Models\Project $project) {
    return view('vendor.filament-kanban.kanban-record', ['record' => $project->ticket]);
})->name('view-project');
