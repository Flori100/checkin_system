<p>Dear {{ $user->name }}</p>

<p>One of your leave days has been deducted because you did not check in today.</p>

<p>Remaining leave days:</p>
<ul>
    <li>{{ $user->leave_days_previous + $user->leave_days_current }}</li>
</ul>

<p>Please make sure to check in daily.</p>