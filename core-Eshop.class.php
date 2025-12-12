<?php
class Eshop{
    private static $pdo;

    public static function init($db){
        self::$pdo = new PDO("mysql:host={$db['host']};dbname={$db['dbname']}", $db['user'], $db['pass']);
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public static function addItemToCatalog(Book $book){
        $stmt = self::$pdo->prepare("CALL spAddItemToCatalog(?,?,?,?)");
        return $stmt->execute([$book->title, $book->author, $book->price, $book->pubyear]);
    }

    public static function getItemsFromCatalog(){
        $stmt = self::$pdo->prepare("CALL spGetCatalog()");
        $stmt->execute();
        $stmt->setFetchMode(PDO::FETCH_CLASS, 'Book');
        return new IteratorIterator($stmt);
    }

    public static function addItemToBasket($id){
        Basket::add($id);
    }

    public static function removeItemFromBasket($id){
        Basket::remove($id);
    }

    public static function getItemsFromBasket(){
        $basket = Basket::read();
        $order_id = $basket['order-id'] ?? '';
        $stmt = self::$pdo->prepare("CALL spGetItemsForBasket(?)");
        $stmt->execute([$order_id]);
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Book');
    }

    public static function saveOrder(Order $order){
        try{
            self::$pdo->beginTransaction();
            $stmt = self::$pdo->prepare("CALL spSaveOrder(?,?,?,?,?,?)");
            $stmt->execute([$order->order_id, $order->customer, $order->email, $order->phone, $order->address, $order->created]);

            $stmt2 = self::$pdo->prepare("CALL spSaveOrderedItems(?,?,?)");
            foreach($order->items as $id => $qty){
                $stmt2->execute([$order->order_id, $id, $qty]);
            }
            self::$pdo->commit();
            Basket::create();
            return true;
        }catch(Exception $e){
            self::$pdo->rollback();
            return false;
        }
    }

    public static function getOrders(){
        $stmt = self::$pdo->prepare("CALL spGetOrders()");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Order');
    }

    public static function getOrderedItems($order_id){
        $stmt = self::$pdo->prepare("CALL spGetOrderedItems(?)");
        $stmt->execute([$order_id]);
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'Book');
    }

    public static function userAdd(User $user){
        $hash = password_hash($user->password, PASSWORD_DEFAULT);
        $stmt = self::$pdo->prepare("CALL spSaveAdmin(?,?,?)");
        return $stmt->execute([$user->login, $hash, $user->email]);
    }

    public static function userGet($login){
        $stmt = self::$pdo->prepare("CALL spGetAdmin(?)");
        $stmt->execute([$login]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if($row){
            $u = new User();
            $u->login = $row['login'];
            $u->password = $row['password'];
            $u->email = $row['email'];
            return $u;
        }
        return null;
    }

    public static function isAdmin(){
        return !empty($_SESSION['admin']);
    }

    public static function logIn($login){
        $_SESSION['admin'] = $login;
    }

    public static function logOut(){
        unset($_SESSION['admin']);
    }
}
?>













