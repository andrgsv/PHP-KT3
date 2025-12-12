<?php

class Basket{
    private static $basket = [];

    public static function init(){
        if(isset($_COOKIE['eshop'])){
            self::$basket = json_decode($_COOKIE['eshop'], true);
        }else{
            self::create();
        }
    }

    public static function create(){
        self::$basket = ['order-id' => uniqid()];
        self::save();
    }

    public static function read(){
        return self::$basket;
    }

    public static function add($id){
        $id = (int)$id;
        self::$basket[$id] = (self::$basket[$id] ?? 0) + 1;
        self::save();
    }

    public static function remove($id){
        $id = (int)$id;
        unset(self::$basket[$id]);
        self::save();
    }

    public static function save(){
        setcookie('eshop', json_encode(self::$basket), time() + 2592000, '/');
    }
}
?>









