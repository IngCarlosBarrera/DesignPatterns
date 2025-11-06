<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MessageContext;
use App\Strategies\ConsoleMessageStrategy;
use App\Strategies\JsonMessageStrategy;
use App\Strategies\TxtMessageStrategy;

class MessageController extends Controller
{
    public function show(Request $request)
    {
        $type = $request->query('type', 'json'); // Por defecto JSON
        $message = "Hola desde Laravel Strategy Pattern!";

        switch ($type) {
            case 'console':
                $strategy = new ConsoleMessageStrategy();
                break;
            case 'txt':
                $strategy = new TxtMessageStrategy();
                break;
            default:
                $strategy = new JsonMessageStrategy();
                break;
        }

        $context = new MessageContext($strategy);
        return response($context->execute($message));
    }
}
