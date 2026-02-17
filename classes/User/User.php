<?php
namespace classes\User;

class User{

    public function __construct(
        private string $UserLogin,
        private string $UserPassword,
        private string $UserName,
        private string $UserEmail,
        private int $UserRole = 0
    ){

    }
    public function create(){
        // create row in DB with data from $arUserCreeds
        // return user_id
    }
    public function getById($user_id): int{
        // вернуть из базы все поля пользователя
        return 0;
    }
    //  TODO - запускать сессию и сохраянть туда креды
    //  TODO - сигнлтон при логине
    //  TODO - после создания возвращать ID
}