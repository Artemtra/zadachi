<?php

namespace App\Controllers;

use App\Interfaces\ProductRepositoryInterface;
use App\Models\Product;
use App\Views\FrontView;
use Laminas\Diactoros\Response;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

class FrontController
{
    private ProductRepositoryInterface $productRepository;
    private FrontView $front_view;

    public function __construct( ProductRepositoryInterface $repository, FrontView $frontview)
    {
        $this->productRepository = $repository;
        $this->front_view = $frontview;
    }

    public function responseWrapper(string $str):ResponseInterface
    {
        $response = new Response();
        $response->getBody()->write($str);
        return $response;

    }
    public function index(ServerRequestInterface $request): ResponseInterface
    {
        $posts = $this->productRepository->all();
        $html = $this->front_view->homePage($posts);
        return $this->responseWrapper($html);
    }

    public function showPost(ServerRequestInterface $request, array $args): ResponseInterface
    {
        $id = (int)$args['id'];
        $post = $this->productRepository->find($id);
        if (!$post) {
            $html = $this->front_view->error404();
            return $this->responseWrapper($html);
        }
        $html = $this->front_view->article($post);
        return $this->responseWrapper($html);
    }

}