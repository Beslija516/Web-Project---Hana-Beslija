<?php

use OpenApi\Attributes as OA;

class AuthPaths
{
    #[OA\Post(
        path: '/auth/register',
        tags: ['auth'],
        summary: 'Registracija (uvijek uloga client), vraća token',
        security: [],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/RegisterInput')),
        responses: [
            new OA\Response(response: 201, description: 'Registrovan', content: new OA\JsonContent(ref: '#/components/schemas/AuthResponse')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 429, description: 'Previše registracija s iste adrese (5 na sat)', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function postAuthRegister() {}

    #[OA\Post(
        path: '/auth/login',
        tags: ['auth'],
        summary: 'Prijava, vraća JWT token',
        security: [],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/LoginInput')),
        responses: [
            new OA\Response(response: 200, description: 'Prijavljen', content: new OA\JsonContent(ref: '#/components/schemas/AuthResponse')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, description: 'Pogrešan email ili lozinka', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 403, description: 'Račun je blokiran', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 429, description: 'Previše neuspješnih pokušaja (5 u 15 minuta)', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function postAuthLogin() {}

    #[OA\Post(
        path: '/auth/forgot-password',
        tags: ['auth'],
        summary: 'Pošalji link za novu lozinku na email (Mailtrap)',
        security: [],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ForgotPasswordInput')),
        responses: [
            new OA\Response(response: 200, description: 'Uvijek isti odgovor, da se ne otkrije postoji li email', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest')
        ]
    )]
    public function postAuthForgotPassword() {}

    #[OA\Post(
        path: '/auth/reset-password',
        tags: ['auth'],
        summary: 'Postavi novu lozinku s tokenom iz emaila',
        security: [],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/PasswordResetInput')),
        responses: [
            new OA\Response(response: 200, description: 'Lozinka promijenjena', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 400, description: 'Neispravan ili istekao link, ili slaba lozinka', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function postAuthResetPassword() {}

    #[OA\Get(
        path: '/auth/me',
        tags: ['auth'],
        summary: 'Prijavljeni korisnik',
        responses: [
            new OA\Response(response: 200, description: 'Moj profil', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function getAuthMe() {}

    #[OA\Put(
        path: '/auth/password',
        tags: ['auth'],
        summary: 'Promijeni svoju lozinku',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/PasswordChangeInput')),
        responses: [
            new OA\Response(response: 200, description: 'Promijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function putAuthPassword() {}
}
