<?php

namespace Core\Routing;

enum ParamType: string
{
    case STR = 'string';
    case INT = 'int';
    case FLOAT = 'float';
    case BOOL = 'boolean';
}
