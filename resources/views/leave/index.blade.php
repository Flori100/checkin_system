<x-app-layout>

    <div x-data="{ showModal: false, selectedId: null }" class="flex flex-col items-center justify-center gap-10 p-6">
        <x-leave-table 
            title="Pending Leave Requests"
            :requests="$pending"
            :type="App\LeaveStatus::Pending->value"
        />

        <x-leave-table 
            title="Approved Leave Requests" 
            :requests="$approved" 
            :type="App\LeaveStatus::Approved->value" 
        />

        <x-leave-table 
            title="Rejected Leave Requests" 
            :requests="$rejected" 
            :type="App\LeaveStatus::Rejected->value" 
        />

        <x-rejection-reason-modal />
    </div>
</x-app-layout>
