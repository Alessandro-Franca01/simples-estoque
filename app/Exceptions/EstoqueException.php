<?php

namespace App\Exceptions;

use RuntimeException;

/** Regra de estoque violada; a mensagem é exibida ao usuário. */
class EstoqueException extends RuntimeException {}
