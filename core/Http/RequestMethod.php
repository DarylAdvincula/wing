<?php

namespace Core\Http;

enum RequestMethod: string
{
    case GET = "get";
    case POST = "post";
    case PUT = "put";
    case PATCH = "patch";
    case DELETE = "delete";
}
