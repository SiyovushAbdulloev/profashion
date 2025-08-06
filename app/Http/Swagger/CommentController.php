<?php

namespace App\Http\Swagger;

use OpenApi\Annotations as OA;

/**
 * @OA\Get(
 *     path="/api/users/{user}/posts/{id}/comments",
 *     summary="Get paginated user post's comments",
 *     tags={"Comments"},
 *
 *     @OA\Parameter(
 *         description="Id of a user",
 *         name="user",
 *         in="path",
 *         required=true,
 *     ),
 *
 *     @OA\Parameter(
 *         description="Id of a post",
 *         name="id",
 *         in="path",
 *         required=true,
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Get paginated user post's comments",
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
 *                         property="body",
 *                         type="string",
 *                         example="Testing post body",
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
 *                     example="http://localhost/api/users/1/posts/1/comments?page=1",
 *                 ),
 *                 @OA\Property(
 *                     property="last",
 *                     type="string",
 *                     example="http://localhost/api/users1/posts/1/comments?page=10",
 *                 ),
 *                 @OA\Property(
 *                     property="prev",
 *                     type="string",
 *                     example="http://localhost/api/users1/posts/1/comments?page=4",
 *                 ),
 *                 @OA\Property(
 *                     property="next",
 *                     type="string",
 *                     example="http://localhost/api/users1/posts/1/comments?page=6",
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
 *                     example="http://localhost/api/users/1/posts/1/comments",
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
 *     ),
 *
 *     @OA\Response(
 *          response=404,
 *          description="User not found|Post not found",
 *
 *          @OA\JsonContent(
 *              @OA\Property(
 *                   property="message",
 *                   type="string",
 *                   example="No query results for model...",
 *              )
 *          )
 *      )
 * ),
 *
 * @OA\Get(
 *     path="/api/users/{user}/comments",
 *     summary="Get paginated user's comments",
 *     tags={"Comments"},
 *
 *     @OA\Parameter(
 *         description="Id of a user",
 *         name="user",
 *         in="path",
 *         required=true,
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Get paginated user's comments",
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
 *                         property="body",
 *                         type="string",
 *                         example="Testing post body",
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
 *                     example="http://localhost/api/users/1/comments?page=1",
 *                 ),
 *                 @OA\Property(
 *                     property="last",
 *                     type="string",
 *                     example="http://localhost/api/users1/comments?page=10",
 *                 ),
 *                 @OA\Property(
 *                     property="prev",
 *                     type="string",
 *                     example="http://localhost/api/users1/comments?page=4",
 *                 ),
 *                 @OA\Property(
 *                     property="next",
 *                     type="string",
 *                     example="http://localhost/api/users1/comments?page=6",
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
 *                     example="http://localhost/api/users/1/posts/1/comments",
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
 *      )
 * ),
 *
 * @OA\Get(
 *     path="/api/posts/{post}/comments",
 *     summary="Get paginated post's comments",
 *     tags={"Comments"},
 *
 *     @OA\Parameter(
 *         description="Id of a post",
 *         name="post",
 *         in="path",
 *         required=true,
 *     ),
 *
 *     @OA\Response(
 *         response=200,
 *         description="Get paginated post's comments",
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
 *                         property="body",
 *                         type="string",
 *                         example="Testing post body",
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
 *                     example="http://localhost/api/posts/1/comments?page=1",
 *                 ),
 *                 @OA\Property(
 *                     property="last",
 *                     type="string",
 *                     example="http://localhost/api/posts/1/comments?page=10",
 *                 ),
 *                 @OA\Property(
 *                     property="prev",
 *                     type="string",
 *                     example="http://localhost/api/posts/1/comments?page=4",
 *                 ),
 *                 @OA\Property(
 *                     property="next",
 *                     type="string",
 *                     example="http://localhost/api/posts/1/comments?page=6",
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
 *                     example="http://localhost/api/posts/1/comments",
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
 *     ),
 *
 *     @OA\Response(
 *          response=404,
 *          description="Post not found",
 *
 *          @OA\JsonContent(
 *              @OA\Property(
 *                   property="message",
 *                   type="string",
 *                   example="No query results for model...",
 *              )
 *          )
 *      )
 * ),
 *
 * @OA\Post(
 *      path="/api/users/{user}/posts/{id}/comments",
 *      summary="Create comment of user's post",
 *      tags={"Comments"},
 *
 *      @OA\Parameter(
 *          description="Id of a user",
 *          name="user",
 *          in="path",
 *          required=true,
 *      ),
 *
 *      @OA\Parameter(
 *          description="Id of a post",
 *          name="id",
 *          in="path",
 *          required=true,
 *      ),
 *
 *      @OA\RequestBody(
 *          @OA\JsonContent(
 *              @OA\Property(
 *                  property="body",
 *                  type="string",
 *                  example="Some body of a comment",
 *              )
 *          )
 *      ),
 *
 *      @OA\Response(
 *          response=200,
 *          description="User post's comment successfully created",
 *
 *          @OA\JsonContent(
 *              @OA\Property(
 *                  property="id",
 *                  type="number",
 *                  example=1,
 *              ),
 *              @OA\Property(
 *                  property="body",
 *                  type="string",
 *                  example="Sample created comment",
 *              ),
 *          )
 *      ),
 *
 *      @OA\Response(
 *            response=404,
 *            description="User not found|Post not found",
 *
 *            @OA\JsonContent(
 *                @OA\Property(
 *                     property="message",
 *                     type="string",
 *                     example="No query results for model...",
 *                )
 *            )
 *        ),
 *
 *      @OA\Response(
 *            response=422,
 *            description="Validation errors",
 *
 *            @OA\JsonContent(
 *                @OA\Property(
 *                    property="message",
 *                    type="string",
 *                    example="Body is required",
 *                ),
 *                @OA\Property(
 *                    property="errors",
 *                    type="object",
 *
 *                     @OA\Property(
 *                         property="body",
 *                         type="array",
 *                         @OA\Items(
 *                             type="string",
 *                             example="Body is maximum 500 letters",
 *                         )
 *                     )
 *                ),
 *            )
 *        ),
 *
 *     @OA\Response(
 *           response=403,
 *           description="User can get only their posts' data",
 *
 *           @OA\JsonContent(
 *               @OA\Property(
 *                    property="message",
 *                    type="string",
 *                    example="This action is unauthorized.",
 *               )
 *           )
 *       ),
 *  ),
 *
 * @OA\Get(
 *       path="/api/users/{user}/posts/{post}/comments/{id}",
 *       summary="Get user post's comment by id",
 *       tags={"Comments"},
 *
 *       @OA\Parameter(
 *           description="Id of a comment",
 *           in="path",
 *           name="id",
 *           required=true,
 *       ),
 *
 *       @OA\Parameter(
 *           description="Id of a post",
 *           in="path",
 *           name="post",
 *           required=true,
 *       ),
 *
 *       @OA\Parameter(
 *           description="Id of a user",
 *           in="path",
 *           name="user",
 *           required=true,
 *       ),
 *
 *       @OA\Response(
 *           response=200,
 *           description="User post comment's data",
 *
 *           @OA\JsonContent(
 *               @OA\Property(
 *                    property="data",
 *                    type="object",
 *                    @OA\Property(
 *                        property="id",
 *                        type="number",
 *                        example=10,
 *                    ),
 *                    @OA\Property(
 *                        property="body",
 *                        type="string",
 *                        example="Testing body of a comment",
 *                    ),
 *                )
 *           )
 *       ),
 *
 *       @OA\Response(
 *           response=404,
 *           description="User not found|Post not found|Comment not found",
 *
 *           @OA\JsonContent(
 *               @OA\Property(
 *                    property="message",
 *                    type="string",
 *                    example="No query results for model...",
 *               )
 *           )
 *       ),
 *
 *       @OA\Response(
 *           response=403,
 *           description="User can get only their comments' data",
 *
 *           @OA\JsonContent(
 *               @OA\Property(
 *                    property="message",
 *                    type="string",
 *                    example="This action is unauthorized.",
 *               )
 *           )
 *       ),
 *   ),
 *
 * @OA\Put(
 *       path="/api/users/{user}/posts/{post}/comments/{id}",
 *       summary="Update a user post's comment",
 *       tags={"Comments"},
 *
 *       @OA\Parameter(
 *           description="Id of a comment",
 *           name="id",
 *           in="path",
 *           required=true
 *       ),
 *
 *       @OA\Parameter(
 *           description="Id of a post",
 *           name="post",
 *           in="path",
 *           required=true
 *       ),
 *
 *       @OA\Parameter(
 *           description="Id of a user",
 *           name="user",
 *           in="path",
 *           required=true
 *       ),
 *
 *       @OA\RequestBody(
 *            @OA\JsonContent(
 *                    @OA\Property(
 *                        property="body",
 *                        type="string",
 *                        example="Maximum 500 letters",
 *                    )
 *            )
 *        ),
 *
 *       @OA\Response(
 *           response=200,
 *           description="User post's comment successfully updated",
 *
 *           @OA\JsonContent(
 *               @OA\Property(
 *                   property="data",
 *                   type="object",
 *
 *                   @OA\Property(
 *                       property="id",
 *                       type="number",
 *                       example=3,
 *                   ),
 *                   @OA\Property(
 *                       property="body",
 *                       type="string",
 *                       example="Testing body of a comment",
 *                   ),
 *               )
 *           )
 *       ),
 *
 *       @OA\Response(
 *            response=404,
 *            description="User not found|Post not found|Comment not found",
 *
 *            @OA\JsonContent(
 *                @OA\Property(
 *                     property="message",
 *                     type="string",
 *                     example="No query results for model...",
 *                )
 *            )
 *        ),
 *
 *       @OA\Response(
 *            response=422,
 *            description="Validation errors",
 *
 *            @OA\JsonContent(
 *                @OA\Property(
 *                    property="message",
 *                    type="string",
 *                    example="Body is required",
 *                ),
 *                @OA\Property(
 *                    property="errors",
 *                    type="object",
 *
 *                     @OA\Property(
 *                         property="body",
 *                         type="array",
 *                         @OA\Items(
 *                             type="string",
 *                             example="Body must be less than 500 letters",
 *                         )
 *                     )
 *                ),
 *            )
 *        ),
 *
 *      @OA\Response(
 *            response=403,
 *            description="User can get only their comments' data",
 *
 *            @OA\JsonContent(
 *                @OA\Property(
 *                     property="message",
 *                     type="string",
 *                     example="This action is unauthorized.",
 *                )
 *            )
 *        ),
 *   ),
 *
 * @OA\Delete(
 *       path="/api/users/{user}/posts/{post}/comments/{id}",
 *       summary="Delete a user post's comment",
 *       tags={"Comments"},
 *
 *       @OA\Parameter(
 *           description="Id of a comment",
 *           name="id",
 *           in="path",
 *           required=true,
 *       ),
 *
 *       @OA\Parameter(
 *           description="Id of a post",
 *           name="post",
 *           in="path",
 *           required=true,
 *       ),
 *
 *       @OA\Parameter(
 *           description="Id of a user",
 *           name="user",
 *           in="path",
 *           required=true,
 *       ),
 *
 *       @OA\Response(
 *           response=200,
 *           description="Comment successfully deleted",
 *
 *           @OA\JsonContent(
 *               @OA\Property(
 *                   property="message",
 *                   type="string",
 *                   example="Comment successfully deleted",
 *               )
 *           )
 *       ),
 *
 *       @OA\Response(
 *           response=500,
 *           description="Comment cannot be deleted",
 *
 *           @OA\JsonContent(
 *               @OA\Property(
 *                   property="message",
 *                   type="string",
 *                   example="Couldn't delete comment",
 *               )
 *           )
 *       ),
 *
 *       @OA\Response(
 *             response=404,
 *             description="User not found|Post not found|Comment not found",
 *
 *             @OA\JsonContent(
 *                 @OA\Property(
 *                      property="message",
 *                      type="string",
 *                      example="No query results for model...",
 *                 )
 *             )
 *         ),
 *
 *      @OA\Response(
 *             response=422,
 *             description="Validation errors",
 *
 *             @OA\JsonContent(
 *                 @OA\Property(
 *                     property="message",
 *                     type="string",
 *                     example="Body is required",
 *                 ),
 *                 @OA\Property(
 *                     property="errors",
 *                     type="object",
 *
 *                      @OA\Property(
 *                          property="body",
 *                          type="array",
 *                          @OA\Items(
 *                              type="string",
 *                              example="Body must be less than 500 letters",
 *                          )
 *                      )
 *                 ),
 *             )
 *         ),
 *
 *      @OA\Response(
 *            response=403,
 *            description="User can get only their comments' data",
 *
 *            @OA\JsonContent(
 *                @OA\Property(
 *                     property="message",
 *                     type="string",
 *                     example="This action is unauthorized.",
 *                )
 *            )
 *        ),
 *   )
 */
class CommentController
{

}
