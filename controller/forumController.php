<?php

require_once '../model/Database.php';
$bdd = new Database();

$query = 
    'SELECT id, title, author, content, DATE_FORMAT(date_subject, \'%d/%m/%Y à %Hh%imin%ss\') AS date_subject_fr 
    FROM subject 
    ORDER BY date_subject';

    $donnees = $bdd->findAll($query,[]);

$template = '../view/forumView';
include '../view/layoutView.phtml';