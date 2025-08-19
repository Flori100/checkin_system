<?php

namespace App;

enum TaskStatus:string
{
    case To_do = 'to do';
    case In_progress = 'in progress';
    case Review = 'review';
    case Completed = 'completed';
}
