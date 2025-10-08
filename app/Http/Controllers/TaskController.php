<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(){
        $tasks = Task::all();
        return view('index', compact('tasks'));
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required|string|max:255'
        ], [
            'title.required' => 'Debes escribir una tarea antes de agregarla.',
            'title.max' => 'La tarea no puede tener más de 255 caracteres.',
        ]);
        $task = new Task();
        $task->title = $request->title;
        $task->save();
        return redirect()->back()->with('success', '¡Tarea agregada correctamente!');
    }

    public function update(Request $request, $id){
        $task = Task::findOrFail($id);
        $task->completed = true;
        $task->save();
        return redirect()->back()->with('success', '¡Tarea completada correctamente!');;
    }

    public function delete($id){
        $task = Task::findOrFail($id);
        $task->delete();
        return redirect()->back()->with('success', '¡Tarea eliminada correctamente!');;
    }

}