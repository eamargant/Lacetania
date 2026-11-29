<?php
namespace App\Exceptions;

use Exception;

// Es llança quan es vol retornar un material que no estava prestat
class MaterialNoPrestatException extends Exception {}
