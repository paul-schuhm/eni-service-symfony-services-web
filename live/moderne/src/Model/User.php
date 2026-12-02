<?php

namespace ACDL\App\Model;

use ACDL\App\Model\Address;

readonly class User
{
    public function __construct(
        public Address $address,
        public string $pseudo = "foo",
    ) {
        //Constructeur reste vide.
    }
}