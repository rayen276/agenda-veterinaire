<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::all();
        return view('notifications.index', compact('notifications'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Notification::create([
            'titre' => $request->titre,
            'message' => $request->message,
        ]);

        return redirect()->route('notifications.index')->with('success', 'Notification créée avec succès !');
    }
    public function create()
{
    return view('notifications.create');
}
public function destroy($id)
{
    $notification = Notification::findOrFail($id);
    $notification->delete();

    return redirect()->route('notifications.index')->with('success', 'Notification supprimée avec succès !');
}

}
