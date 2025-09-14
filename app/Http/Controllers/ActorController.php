<?php

namespace App\Http\Controllers;

use App\Models\Actor;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use OpenAI\Client;

class ActorController extends Controller
{
    /**
     * List of all actors
     *
     * @return Factory|Application|View
     */
    public function index() : Factory|Application|View
    {
        $actors = Actor::all();

        return view('actors.index', compact('actors'));
    }


    public function create() : Factory|Application|View
    {
        return view('actors.create');
    }

    /**
     * Store a new actor
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function store(Request $request) : RedirectResponse
    {
        $data = $request->validate([
            'email' => 'required|email|unique:actors,email',
            'description' => 'required|string',
        ]);

        // Check if actor with same description already exists
        $existingActor = Actor::whereRaw('description_sha256 = UNHEX(SHA2(?, 256))', [$data['description']])->first();
        if ($existingActor) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['description' => 'An actor with this description already exists.']);
        }

        try {
            // Extract data from description using OpenAI API
            $extractedData = $this->extractActorData($data['description']);

            // Check if required fields are present
            if (empty($extractedData['first_name']) || empty($extractedData['last_name']) || empty($extractedData['address'])) {
                $errors = [];
                if(empty($extractedData['first_name'])) {
                    $errors[] = 'first name';
                }
                if(empty($extractedData['last_name'])) {
                    $errors[] = 'last name';
                }
                if(empty($extractedData['address'])) {
                    $errors[] = 'address';
                }

                return redirect()->back()
                    ->withInput()
                    ->withErrors(['description' => 'Please add ' . implode(', ', $errors) . ' to your description.']);
            }
        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['description' => 'Failed to process description: ' . $e->getMessage()]);
        }

        // Merge extracted data with form data
        $actorData = array_merge($data, $extractedData);

        Actor::create($actorData);

        return redirect()->route('actors.index')->with('success', 'Actor successfully added');
    }

    /**
     * Extract actor info from description using OpenAI API
     *
     * @throws Exception
     */
    private function extractActorData(string $description): array
    {
        $prompt = "Extract ONLY the information explicitly present in the text. Do not guess or infer any values. If a field is missing or incomplete, set it to null. Return a JSON object with these exact keys: first_name, last_name, address, height, weight, gender, age. Gender must be one of: male, female, other. Height in centimeters (number only). Weight in kilograms (number only). Age as a number. Do not invent names or addresses if they are not explicitly mentioned.\n\nText to analyze: " . $description;

        $client = app(Client::class);

        $response = $client->chat()->create([
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.1,
            'max_tokens' => 500
        ]);

        $content = $response->choices[0]->message->content;

        // Clean up the response to extract JSON
        $content = trim($content);
        if (str_contains($content, '```json')) {
            $content = substr($content, 7);
        }
        if (str_contains($content, '```')) {
            $content = substr($content, 0, -3);
        }

        $extractedData = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception('Failed to parse OpenAI response');
        }

        return $extractedData;
    }

}
