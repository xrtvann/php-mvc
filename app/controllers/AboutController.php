<?php

class AboutController {
    public function index($firstName = null, $lastName = null) {
        echo "$firstName. ' ' . $lastName";
    }
}