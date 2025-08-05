<?php

namespace App\Http\Swagger;

use OpenApi\Annotations as OA;

/**
 * @OA\Get(
 *     path="/api/users",
 *     summary="Get paginated users",
 *     tags={"Users"},
 *
 *     @OA\Response(
 *         response=200,
 *         description="Get paginated users",
 *
 *         @OA\JsonContent(
 *             @OA\Property(
 *                 property="data",
 *                 type="object",
 *                 @OA\Property(
 *                     property="id",
 *                     type="number",
 *                     example="1",
 *                 ),
 *                 @OA\Property(
 *                     property="name",
 *                     type="string",
 *                     example="Testing full name",
 *                 ),
 *                 @OA\Property(
 *                     property="email",
 *                     type="string",
 *                     example="testing@gmail.com",
 *                 ),
 *             ),
 *
 *             @OA\Property(
 *                 property="links",
 *                 type="object",
 *                 @OA\Property(
 *                     property="first",
 *                     type="string",
 *                     example="http://localhost/api/users?page=1",
 *                 ),
 *                 @OA\Property(
 *                     property="last",
 *                     type="string",
 *                     example="http://localhost/api/users?page=10",
 *                 ),
 *                 @OA\Property(
 *                     property="prev",
 *                     type="string",
 *                     example="http://localhost/api/users?page=4",
 *                 ),
 *                 @OA\Property(
 *                     property="next",
 *                     type="string",
 *                     example="http://localhost/api/users?page=6",
 *                 )
 *             ),
 *
 *             @OA\Property(
 *                 property="meta",
 *                 type="object",
 *                 @OA\Property(
 *                     property="current_page",
 *                     type="number",
 *                     example=5,
 *                 ),
 *                 @OA\Property(
 *                     property="from",
 *                     type="number",
 *                     example=4,
 *                 ),
 *                 @OA\Property(
 *                     property="last_page",
 *                     type="number",
 *                     example=10,
 *                 ),
 *                 @OA\Property(
 *                     property="path",
 *                     type="string",
 *                     example="http://localhost/api/users",
 *                 ),
 *                 @OA\Property(
 *                     property="per_page",
 *                     type="number",
 *                     example=15,
 *                 ),
 *                 @OA\Property(
 *                     property="to",
 *                     type="number",
 *                     example=6,
 *                 ),
 *                 @OA\Property(
 *                     property="total",
 *                     type="number",
 *                     example=10,
 *                 ),
 *                 @OA\Property(
 *                     property="links",
 *                     type="array",
 *                     @OA\Items(
 *                         type="object",
 *                         @OA\Property(
 *                             property="url",
 *                             type="string",
 *                             example="null",
 *                         ),
 *                         @OA\Property(
 *                             property="label",
 *                             type="string",
 *                             example="&laquo; Previous",
 *                         ),
 *                         @OA\Property(
 *                             property="active",
 *                             type="boolean",
 *                             example=false,
 *                         ),
 *                     )
 *                 ),
 *             )
 *         )
 *     )
 * )
 */
class UserController
{

}
