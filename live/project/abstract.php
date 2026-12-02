<?php

//Classe abstraite PURE (toutes les méthodes sont abstraites)
// abstract class Persist
// {
//     public abstract function write(mixed $data): int;
//     public abstract function read(mixed $source): string;
// }

//Dans une interface, toutes les méthodes sont abstraites par définition!
//Interface = 1 cas particulier de classe abstraite pure sans propriétés
interface IPersist
{
    public function write(mixed $data): int;
    public function read(mixed $source): string;
}

//Implémenter l'inteface = fournir une implémentation aux méthodes abstraites
class PersistToTextFile implements IPersist
{
    public function write(mixed $data): int
    {
        echo "write $data to file" . PHP_EOL;
        return 1;
    }
    public function read(mixed $source): string
    {
        echo "read from $source (in text file)" . PHP_EOL;
        return "some data";
    }
}

class PeristToDB implements IPersist
{
    public function write(mixed $data): int
    {
        echo "write $data to DB" . PHP_EOL;
        return 1;
    }
    public function read(mixed $source): string
    {
        echo "read from $source (DB)" . PHP_EOL;
        return "some data from DB";
    }
}

// ====== CODE CLIENT ======

$choice = readline("Choose a persistance module (text or db): ");

switch ($choice) {
    case 'text':
        $persist = new PersistToTextFile();
        break;
    case 'db':
        $persist = new PeristToDB();
        break;
    default:
        echo "Peristance module unknown";
        exit;
}

//Dépendance statique (at compilte time)
$result = $persist->write("some data...");

function foo(IPersist $persist){
    $persist->write("aaaa");
}