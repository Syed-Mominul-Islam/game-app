<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;
use Artisan;
use Illuminate\Support\Facades\Response;

class TestController extends Controller
{
    



    // Display a listing of tasks

    public function index(Request $request)
    {
        // Initialize query builder
      
      dd('reached');


        
    }
  
  
  
   public function createPersonalAccessClient(Request $request)
    {


        // Run the passport:client --personal command
        Artisan::call('passport:client', ['--personal' => true]);

        // Check if the command was successful
        $output = Artisan::output();
        if (strpos($output, 'Personal access client created successfully.') !== false) {
            return response()->json(['message' => 'Personal Access Client created successfully!']);
        }

        return response()->json(['error' => 'Failed to create Personal Access Client'], 500);
    }


   
}