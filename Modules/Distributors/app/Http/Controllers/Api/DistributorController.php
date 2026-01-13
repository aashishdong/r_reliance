<?php

namespace Modules\Distributors\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Distributors\Models\Distributor;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DistributorController extends Controller
{
    /**
     * @OA\Get(
     *     path="/distributors",
     *     summary="Get list of distributors",
     *     description="Returns list of all distributors with their location details",
     *     tags={"Distributors"},
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="ABC Distributors"),
     *                 @OA\Property(property="contact_number", type="string", example="+977-9841234567"),
     *                 @OA\Property(property="email_address", type="string", example="contact@abc.com"),
     *                 @OA\Property(property="city", type="string", example="Kathmandu"),
     *                 @OA\Property(property="website", type="string", example="https://abc.com"),
     *                 @OA\Property(property="google_maps_address", type="string"),
     *                 @OA\Property(property="remarks", type="string"),
     *                 @OA\Property(property="province", type="string", example="Bagmati"),
     *                 @OA\Property(property="district", type="string", example="Kathmandu"),
     *                 @OA\Property(property="municipality", type="string", example="Kathmandu Metropolitan City"),
     *                 @OA\Property(property="full_address", type="string", example="Kathmandu, Kathmandu Metropolitan City, Kathmandu, Bagmati")
     *             )
     *         )
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $distributors = Distributor::with(['province', 'district', 'municipality'])->get();

        foreach ($distributors as $distributor) {
            $addressParts = [];

            if ($distributor->city) {
                $addressParts[] = $distributor->city;
            }
            if ($distributor->municipality) {
                $addressParts[] = $distributor->municipality->name;
            }
            if ($distributor->district) {
                $addressParts[] = $distributor->district->district_name;
            }
            if ($distributor->province) {
                $addressParts[] = $distributor->province->province_name;
            }

            $distributor->full_address = implode(', ', $addressParts);
        }
          
        return response()->json($distributors);
    }


      /**
     * @OA\Get(
     *     path="/distributors/{id}",
     *     summary="Get distributor details",
     *     description="Returns detailed information about a specific distributor",
     *     tags={"Distributors"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Distributor ID",
     *         required=true,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="ABC Distributors"),
     *             @OA\Property(property="contact_number", type="string", example="+977-9841234567"),
     *             @OA\Property(property="email_address", type="string", example="contact@abc.com"),
     *             @OA\Property(property="city", type="string", example="Kathmandu"),
     *             @OA\Property(property="website", type="string", example="https://abc.com"),
     *             @OA\Property(property="google_maps_address", type="string"),
     *             @OA\Property(property="remarks", type="string"),
     *             @OA\Property(property="province", type="object",
     *                 @OA\Property(property="id", type="integer"),
     *                 @OA\Property(property="province_name", type="string", example="Bagmati")
     *             ),
     *             @OA\Property(property="district", type="object",
     *                 @OA\Property(property="id", type="integer"),
     *                 @OA\Property(property="district_name", type="string", example="Kathmandu")
     *             ),
     *             @OA\Property(property="municipality", type="object",
     *                 @OA\Property(property="id", type="integer"),
     *                 @OA\Property(property="name", type="string", example="Kathmandu Metropolitan City")
     *             ),
     *             @OA\Property(property="full_address", type="string", example="Kathmandu, Kathmandu Metropolitan City, Kathmandu, Bagmati")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Distributor not found"
     *     )
     * )
     */
    public function show(Request $request, $id): JsonResponse
    {
        $distributor = Distributor::with(['province', 'district', 'municipality'])->where('id', $id)->firstOrFail();

        $addressParts = [];

        if ($distributor->city) {
            $addressParts[] = $distributor->city;
        }
        if ($distributor->municipality) {
            $addressParts[] = $distributor->municipality->name;
        }
        if ($distributor->district) {
            $addressParts[] = $distributor->district->district_name;
        }
        if ($distributor->province) {
            $addressParts[] = $distributor->province->province_name;
        }

        $distributor->full_address = implode(', ', $addressParts);
      
        return response()->json($distributor);
    }
}
