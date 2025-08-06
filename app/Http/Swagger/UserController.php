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
 *                 type="array",
 *                 @OA\Items(
 *                     schema="object",
 *                     @OA\Property(
 *                         property="id",
 *                         type="number",
 *                         example="1",
 *                     ),
 *                     @OA\Property(
 *                         property="name",
 *                         type="string",
 *                         example="Testing full name",
 *                     ),
 *                     @OA\Property(
 *                         property="email",
 *                         type="string",
 *                         example="testing@gmail.com",
 *                     ),
 *                 )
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
 * ),
 *
 * @OA\Post(
 *     path="/api/users",
 *     summary="Create a user",
 *     tags={"Users"},
 *
 *     @OA\RequestBody(
 *         @OA\JsonContent(
 *                 @OA\Property(
 *                     property="name",
 *                     type="string",
 *                     example="Maximum 255 letters",
 *                 ),
 *                 @OA\Property(
 *                     property="email",
 *                     type="string",
 *                     example="validemail@gmail.com",
 *                 ),
 *                 @OA\Property(
 *                     property="password",
 *                     type="string",
 *                     example="Minimum 8 letters",
 *                 ),
 *                 @OA\Property(
 *                     property="password_confirmation",
 *                     type="string",
 *                     example="Minimum 8 letters",
 *                 ),
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="User successfully created",
 *
 *         @OA\JsonContent(
 *             @OA\Property(
 *                 property="data",
 *                 type="object",
 *                 @OA\Property(
 *                     property="id",
 *                     type="number",
 *                     example=1,
 *                 ),
 *                 @OA\Property(
 *                     property="name",
 *                     type="string",
 *                     example="Tesing full name",
 *                 ),
 *                 @OA\Property(
 *                     property="email",
 *                     type="string",
 *                     example="unique_email@gmail.com",
 *                 ),
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=422,
 *         description="Validation errors",
 *
 *         @OA\JsonContent(
 *             @OA\Property(
 *                 property="message",
 *                 type="string",
 *                 example="Email must be unique",
 *             ),
 *             @OA\Property(
 *                 property="errors",
 *                 type="object",
 *
 *                  @OA\Property(
 *                      property="email",
 *                      type="array",
 *                      @OA\Items(
 *                          type="string",
 *                          example="Email is required",
 *                      )
 *                  )
 *             ),
 *         )
 *     )
 * ),
 *
 * @OA\Get(
 *     path="/api/users/{id}",
 *     summary="Get user by id",
 *     tags={"Users"},
 *
 *     @OA\Parameter(
 *         description="Id of a user",
 *         in="path",
 *         name="id",
 *         required=true,
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="User's data",
 *
 *         @OA\JsonContent(
 *             @OA\Property(
 *                  property="data",
 *                  type="object",
 *                  @OA\Property(
 *                      property="id",
 *                      type="number",
 *                      example=10,
 *                  ),
 *                  @OA\Property(
 *                      property="name",
 *                      type="string",
 *                      example="Testing full name",
 *                  ),
 *                  @OA\Property(
 *                      property="email",
 *                      type="string",
 *                      example="validemail@gmail.com",
 *                  ),
 *              )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=404,
 *         description="User not found",
 *
 *         @OA\JsonContent(
 *             @OA\Property(
 *                  property="message",
 *                  type="string",
 *                  example="No query results for model...",
 *             )
 *         )
 *     )
 * ),
 *
 * @OA\Put(
 *     path="/api/users/{id}",
 *     summary="Update a user",
 *     tags={"Users"},
 *
 *     @OA\Parameter(
 *         description="Id of a user",
 *         name="id",
 *         in="path",
 *         required=true
 *     ),
 *
 *     @OA\RequestBody(
 *          @OA\JsonContent(
 *                  @OA\Property(
 *                      property="name",
 *                      type="string",
 *                      example="Maximum 255 letters",
 *                  ),
 *                  @OA\Property(
 *                      property="email",
 *                      type="string",
 *                      example="validemail@gmail.com",
 *                  ),
 *                  @OA\Property(
 *                      property="password",
 *                      type="string",
 *                      example="Minimum 8 letters",
 *                  ),
 *                  @OA\Property(
 *                      property="password_confirmation",
 *                      type="string",
 *                      example="Minimum 8 letters",
 *                  ),
 *          )
 *      ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="User successfully updated",
 *
 *         @OA\JsonContent(
 *             @OA\Property(
 *                 property="data",
 *                 type="object",
 *
 *                 @OA\Property(
 *                     property="id",
 *                     type="number",
 *                     example=3,
 *                 ),
 *                 @OA\Property(
 *                     property="name",
 *                     type="string",
 *                     example="Full name testing",
 *                 ),
 *                 @OA\Property(
 *                     property="email",
 *                     type="string",
 *                     example="testing@gmail.com",
 *                 ),
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *          response=404,
 *          description="User not found",
 *
 *          @OA\JsonContent(
 *              @OA\Property(
 *                   property="message",
 *                   type="string",
 *                   example="No query results for model...",
 *              )
 *          )
 *      ),
 *
 *     @OA\Response(
 *          response=422,
 *          description="Validation errors",
 *
 *          @OA\JsonContent(
 *              @OA\Property(
 *                  property="message",
 *                  type="string",
 *                  example="Email must be unique",
 *              ),
 *              @OA\Property(
 *                  property="errors",
 *                  type="object",
 *
 *                   @OA\Property(
 *                       property="email",
 *                       type="array",
 *                       @OA\Items(
 *                           type="string",
 *                           example="Email is required",
 *                       )
 *                   )
 *              ),
 *          )
 *      )
 * ),
 *
 * @OA\Delete(
 *     path="/api/users/{id}",
 *     summary="Delete a user",
 *     tags={"Users"},
 *
 *     @OA\Parameter(
 *         description="Id of a user",
 *         name="id",
 *         in="path",
 *         required=true,
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="User successfully deleted",
 *
 *         @OA\JsonContent(
 *             @OA\Property(
 *                 property="message",
 *                 type="string",
 *                 example="User successfully deleted",
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *         response=500,
 *         description="User cannot be deleted",
 *
 *         @OA\JsonContent(
 *             @OA\Property(
 *                 property="message",
 *                 type="string",
 *                 example="Couldn't delete user",
 *             )
 *         )
 *     ),
 *
 *     @OA\Response(
 *           response=404,
 *           description="User not found",
 *
 *           @OA\JsonContent(
 *               @OA\Property(
 *                    property="message",
 *                    type="string",
 *                    example="No query results for model...",
 *               )
 *           )
 *       ),
 * )
 */
class UserController
{

}
