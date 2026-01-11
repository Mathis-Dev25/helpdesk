<?php


function hasAdmin()
{
    if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 1) {
        return true;
    }else{
        return false;
    }
}

