<?php
namespace classes\User;

class User{

    public function __construct(
        public $user_name,
        public $user_login,
        public $user_password,
        public $user_email="",
        public $user_role="",
        protected $arUserCreeds=[]
    ) {
        $this->arUserCreeds["user_name"]=$user_name;
        $this->arUserCreeds["user_login"]=$user_login;
        $this->arUserCreeds["user_password"]=$user_password;
        $this->arUserCreeds["user_email"]=$user_email;
        $this->arUserCreeds["user_role"]=$user_role;
    }

    public function createUser($arUserCreeds = []){
        // create row in DB with data from $arUserCreeds
        // return user_id
    }
    public function getUser($user_id): int{
        // вернуть из базы все поля пользователя
    }
    //  TODO - запускать сессию и сохраянть туда креды
    //  TODO - сигнлтон при логине
    //  TODO - после создания возвращать ID
}