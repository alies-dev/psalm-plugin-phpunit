<?php

namespace CliOnly\WithDev\Tests;

function start(Contract $c): string
{
    // error: CliOnlyCall "The method CliOnly\WithDev\Tests\Contract::boot() only runs from the command line"
    return $c::boot();
}
