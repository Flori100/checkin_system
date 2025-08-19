<?php

namespace App;

enum ProjectStatus:string
{
    case In_progress = 'in_progress';
    case Finished = 'finished';
    case Archived = 'archived';
}
