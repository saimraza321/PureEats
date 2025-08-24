<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class IngredientController extends Controller
{
    public function checkHalalStatus(Request $request)
    {
        $request->validate([
            'barcode' => 'required|string'
        ]);

        $barcode = $request->barcode;

        // ✅ Step 1: Check if product already exists in database
        $existingProduct = Product::where('barcode', $barcode)->first();

        if ($existingProduct) {
            return response()->json([
                'product_name' => $existingProduct->product_name,
                'ingredients_openfoodfacts' => $existingProduct->ingredients_openfoodfacts,
                'ingredients_secondary_api' => $existingProduct->ingredients_secondary_api,
                'combined_ingredients' => $existingProduct->combined_ingredients,
                'ai_analysis' => $existingProduct->ai_analysis,
                'source' => 'database'
            ]);
        }

        // ❌ Not found in DB — Fetch from OpenFoodFacts
        $response = Http::timeout(60)->get("https://world.openfoodfacts.org/api/v0/product/{$barcode}.json");


        if (!$response->ok() || $response['status'] != 1) {
            return response()->json(['error' => 'Product not found in OpenFoodFacts'], 404);
        }

        $product = $response['product'];
        $productName = $product['product_name'] ?? 'Unknown Product';

        // Handle raw ingredients as received (no changes or transformations)
        $ingredientsText1 = $product['ingredients_text'] ?? '';

        // Step 2: Get secondary ingredients from Spoonacular API
        $spoonacularApiKey = env('SPOONACULAR_API_KEY');
        $spoonacularResponse = Http::get("https://api.spoonacular.com/food/products/upc/{$barcode}", [
            'apiKey' => $spoonacularApiKey,
        ]);

        $ingredientsText2 = '';
        if ($spoonacularResponse->ok()) {
            $spoonacularData = $spoonacularResponse->json();
            $ingredients = $spoonacularData['ingredients'] ?? null;
        
            if (is_array($ingredients)) {
                // Convert array of ingredients to comma-separated string (e.g., based on name field)
                $ingredientsText2 = collect($ingredients)->pluck('name')->implode(', ');
            } else {
                $ingredientsText2 = $spoonacularData['ingredientsText'] ?? '';
            }
        }
        
        // Step 3: Call OpenRouter AI for Halal status — Send raw ingredients directly
        $openRouterApiKey = env('OPENROUTER_API_KEY');

        // Send the raw variables (ingredientsText1, ingredientsText2) directly without any modifications
        $aiResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $openRouterApiKey,
            'Content-Type' => 'application/json'
        ])->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => 'mistralai/mistral-7b-instruct:free',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => "You are an expert in Islamic dietary laws. Based on the following ingredients, respond with only one word: 'Halal' if all ingredients are halal, or 'Haram' if any ingredient is haram or doubtful. Do not explain. Ingredients: OpenFoodFacts: {$ingredientsText1} | Spoonacular: {$ingredientsText2}"

                ]
            ]
        ]);

        // Ensure AI response is valid
        $aiText = $aiResponse['choices'][0]['message']['content'] ?? 'AI response not available';

        // Step 4: Save to database
        Product::updateOrCreate(
            ['barcode' => $barcode],
            [
                'product_name' => $productName,
                'ingredients_openfoodfacts' => $ingredientsText1,
                'ingredients_secondary_api' => $ingredientsText2,
                'combined_ingredients' => $ingredientsText1 . ', ' . $ingredientsText2,
                'ai_analysis' => $aiText,
            ]
        );
        
        // Step 5: Return the result
        return response()->json([
            'product_name' => $productName,
            'ingredients_openfoodfacts' => $ingredientsText1,
            'ingredients_secondary_api' => $ingredientsText2,
            'combined_ingredients' => $ingredientsText1 . ', ' . $ingredientsText2, // Combine for response
            'ai_analysis' => $aiText,
            'source' => 'api'
        ]);
    }
}

