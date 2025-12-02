<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Command Handlers
    |--------------------------------------------------------------------------
    |
    | This array maps commands to their respective handlers.
    | Commands represent write operations (Create, Update, Delete).
    |
    */

    'commands' => [
        // Auth
        \App\Domain\Auth\Commands\LoginCommand::class => \App\Domain\Auth\Handlers\LoginHandler::class,
        \App\Domain\Auth\Commands\LogoutCommand::class => \App\Domain\Auth\Handlers\LogoutHandler::class,
        \App\Domain\Auth\Commands\RegisterCommand::class => \App\Domain\Auth\Handlers\RegisterHandler::class,
        \App\Domain\Auth\Commands\ChangePasswordCommand::class => \App\Domain\Auth\Handlers\ChangePasswordHandler::class,

        // Book
        \App\Domain\Book\Commands\CreateBookCommand::class => \App\Domain\Book\Handlers\CreateBookHandler::class,
        \App\Domain\Book\Commands\UpdateBookCommand::class => \App\Domain\Book\Handlers\UpdateBookHandler::class,
        \App\Domain\Book\Commands\DeleteBookCommand::class => \App\Domain\Book\Handlers\DeleteBookHandler::class,

        // Book Rental
        \App\Domain\BookRental\Commands\RentBookCommand::class => \App\Domain\BookRental\Handlers\RentBookHandler::class,
        \App\Domain\BookRental\Commands\ReturnBookCommand::class => \App\Domain\BookRental\Handlers\ReturnBookHandler::class,
        \App\Domain\BookRental\Commands\ExtendRentalCommand::class => \App\Domain\BookRental\Handlers\ExtendRentalHandler::class,

        // User
        \App\Domain\User\Commands\CreateUserCommand::class => \App\Domain\User\Handlers\CreateUserHandler::class,
        \App\Domain\User\Commands\UpdateUserCommand::class => \App\Domain\User\Handlers\UpdateUserHandler::class,
        \App\Domain\User\Commands\DeleteUserCommand::class => \App\Domain\User\Handlers\DeleteUserHandler::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Query Handlers
    |--------------------------------------------------------------------------
    |
    | This array maps queries to their respective handlers.
    | Queries represent read operations (Get, List, Search).
    |
    */

    'queries' => [
        // Book
        \App\Domain\Book\Queries\GetBookQuery::class => \App\Domain\Book\Handlers\GetBookHandler::class,
        \App\Domain\Book\Queries\ListBooksQuery::class => \App\Domain\Book\Handlers\ListBooksHandler::class,

        // Book Rental
        \App\Domain\BookRental\Queries\GetRentalQuery::class => \App\Domain\BookRental\Handlers\GetRentalHandler::class,
        \App\Domain\BookRental\Queries\ListUserRentalsQuery::class => \App\Domain\BookRental\Handlers\ListUserRentalsHandler::class,
        \App\Domain\BookRental\Queries\ListAllRentalsQuery::class => \App\Domain\BookRental\Handlers\ListAllRentalsHandler::class,

        // User
        \App\Domain\User\Queries\GetUserQuery::class => \App\Domain\User\Handlers\GetUserHandler::class,
        \App\Domain\User\Queries\ListUsersQuery::class => \App\Domain\User\Handlers\ListUsersHandler::class,
    ],

];
