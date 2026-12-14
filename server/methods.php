<?php

require_once __DIR__ . "/connection.php";

class Player {
    public static function all() {
        global $pdo;

        try {
            $stmt = $pdo->prepare("SELECT * FROM player");
            $stmt->execute();
            $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);
            Response::send($teams);
        } catch (Throwable $e) {
            $msg = $e->getMessage();
            error_log($msg);
            return Response::send(["error" => $msg], 500);
        }
    }

    public static function country($country) {
        global $pdo;

        try {
            $stmt = $pdo->prepare("SELECT * FROM player WHERE country = :country");
            $stmt->execute(["country" => $country]);
            $players = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return Response::send($players);
        } catch (Throwable $e) {
            $msg = $e->getMessage();
            error_log($msg);
            return Response::send(["error" => $msg], 500);
        }
    }

    public static function GET($input) {
        if (isset($input["id"])) return self::id($input["id"]);
        if (isset($input["country"])) return self::country($input["country"]);

        return self::all();
    }

    public static function id($id) {
        global $pdo;

        try {
            $stmt = $pdo->prepare("SELECT * FROM player WHERE id = :id");

            $stmt->execute(["id" => $id]);

            $team = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$team) return Response::send(["error" => "Team " . $id . " not found"], 404); 

            return Response::send($team);
        } catch (Throwable $e) {
            $msg = $e->getMessage();
            error_log($msg);
            return Response::send(["error" => $msg], 500);
        }
    }
}

class Response {
    public static function send($data, $status = 200) {
        http_response_code($status);
        header("Content-Type: application/json");
        echo json_encode($data);
        exit();
    }
}

class Team {
    public static function all() {
        global $pdo;

        try {
            $stmt = $pdo->prepare("SELECT * FROM team");
            $stmt->execute();
            $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);
            Response::send($teams);
        } catch (Throwable $e) {
            $msg = $e->getMessage();
            error_log($msg);
            return Response::send(["error" => $msg], 500);
        }
    }

    public static function GET($input) {
        if (isset($input["id"])) return self::id($input["id"]);
        return self::all();
    }

    public static function id($id) {
        global $pdo;

        try {
            $stmt = $pdo->prepare("SELECT * FROM team WHERE id = :id");

            $stmt->execute(["id" => $id]);

            $team = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$team) return Response::send(["error" => "Team " . $id . " not found"], 404); 

            return Response::send($team);
        } catch (Throwable $e) {
            $msg = $e->getMessage();
            error_log($msg);
            return Response::send(["error" => $msg], 500);
        }
    }
}