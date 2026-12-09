<?php
require_once "../interfaces/Publier.php";
require_once "Content.php";

Class Commentaire extends Content {
    private bool $approuver = false;

    public function __construct(User $auteur, private string $text)
    {
        parent::__construct($auteur);
    }
    #[Override]
    public function getType(): string{
        return "Commentaire";
    }
    public function getText(): string{
        return $this-> text;
    }
    public function estApprouver():bool{
        return $this->approuve ;
    }

    public function approuver( User $user):bool{
        if(! $user->isAdmin()){
            throw new RuntimeException("Non autorisé !");
        
        }
        if($this->approuve){
            throw new RuntimeException("Commentaire deja approuve");

        }
        $this->approuve = true;

    }

    




}

