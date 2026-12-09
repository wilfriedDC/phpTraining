<?php

class Blog{
    private array $articles = [];
    private array $users = [];

    public function inscrire(User $u){
        foreach($this->users as $user){
            if($user->getEmail = $u-> getEmail){

            }

        }
        
        $this->users[] = $u;
    }

    public function addPost(Post $post): void{
        $inscrit = false;
         foreach($this->users as $key => $u){
            if($u->getEmail = $post->getAuteur()->getEmail){
                $inscrit = true;
                break;

            }

        }
        if(!$inscrit){
            throw new RuntimeException("Non autorise");
        }

        $this->articles[] = $post;

    }


}