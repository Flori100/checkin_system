<x-app-layout>
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
      <div class="py-12">
        <div class="py-5">
          <div class="flex flex-row justify-end gap-3 py-5">
            <a href="" class="px-4 py-2 font-bold text-white bg-red-700 rounded hover:bg-red-800">
              <div class="flex gap-2 flex-raw">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                </svg>
              <span>Export Not Checked Employees for today</span>
              </div>

            </button>
            
            <a class="px-4 py-2 font-bold text-white bg-green-700 rounded hover:bg-green-800" href="">
              <div class="flex gap-2 flex-raw">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                </svg>
                <span>Export Results</span>
              </div>

              </a>

          
          </div>

          <div class="grid grid-cols-4 gap-3">
            <a href="?yesterday={{ Carbon\Carbon::yesterday()->toDateString() }}" class="px-4 py-2 font-bold text-white bg-orange-500 rounded hover:bg-orange-700">
              Yesterday
            </a>
            <a href="?today={{ Carbon\Carbon::today()->toDateString() }}" class="px-4 py-2 font-bold text-white bg-green-500 rounded hover:bg-green-700">
              Today
            </a>
            <a href="?week={{ Carbon\Carbon::today()->startOfWeek()->toDateString() . '/' . Carbon\Carbon::today()->endOfWeek()->toDateString() }}" class="px-4 py-2 font-bold text-white bg-yellow-500 rounded hover:bg-yellow-700">
              This week
            </a>
            <a href="?month={{ Carbon\Carbon::today()->startOfMonth()->toDateString() . '/' . Carbon\Carbon::today()->endOfMonth()->toDateString() }}" class="px-4 py-2 font-bold text-white bg-blue-500 rounded hover:bg-blue-700">
              This month
            </a>
          </div>

          <form action="{{ route('dashboard.index') }}" method="GET">
            <div class="grid grid-cols-4 gap-3 pt-4">
              <div>
                <select id="employee" name="employee" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                  <option disabled selected>Choose an employee</option>
                  @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}"
                    @if (request('employee') == $employee->id)
                      selected
                    @endif  
                    >
                      {{ $employee->name }}
                    </option>
                  @endforeach
                </select>
              </div>
              
              <div
                class="relative mb-3"
                data-te-datepicker-init
                data-te-inline="true"
                data-te-input-wrapper-init>
                <input
                  type="text"
                  name="starting_date"
                  class="peer block min-h-[auto] h-10 w-full rounded border-0 bg-white px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 dark:peer-focus:text-primary [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
                  placeholder="Select starting date"
                  value="{{ request('starting_date') ?? '' }}"
                  />
                <label
                  for="floatingInput"
                  class="pointer-events-none absolute left-3 top-0 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-primary peer-data-[te-input-state-active]:-translate-y-[0.9rem] peer-data-[te-input-state-active]:scale-[0.8] motion-reduce:transition-none dark:text-neutral-200 dark:peer-focus:text-primary"
                  >Select starting date</label
                >
              </div>

              <div
                class="relative mb-3"
                data-te-datepicker-init
                data-te-inline="true"
                data-te-input-wrapper-init>
                <input
                  type="text"
                  name="ending_date"
                  class="peer block min-h-[auto] h-10 w-full rounded border-0 bg-white px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[te-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-neutral-200 dark:placeholder:text-neutral-200 dark:peer-focus:text-primary [&:not([data-te-input-placeholder-active])]:placeholder:opacity-0"
                  placeholder="Select ending date" 
                  value="{{ request('ending_date') ?? '' }}"
                  />
                <label
                  for="floatingInput"
                  class="pointer-events-none absolute left-3 top-0 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-primary peer-data-[te-input-state-active]:-translate-y-[0.9rem] peer-data-[te-input-state-active]:scale-[0.8] motion-reduce:transition-none dark:text-neutral-200 dark:peer-focus:text-primary"
                  >Select ending date</label
                >
              </div>

              <button class="h-10 px-4 py-2 font-bold text-white bg-green-700 rounded hover:bg-green-900">
                Advanced Search
              </button>
             
            </div>
            </form>
          </div>
      
        <div class="mb-3">
          <div class="relative flex flex-wrap items-stretch w-full mb-4">
            <input
              id="datatable-search-input"
              type="search"
              class="relative m-0 -mr-0.5 block w-[1px] min-w-0 flex-auto rounded border border-solid border-neutral-300 bg-transparent bg-clip-padding px-3 py-[0.25rem] text-base font-normal leading-[1.6] text-neutral-700 outline-none transition duration-200 ease-in-out focus:z-[3] focus:border-primary focus:text-neutral-700 focus:shadow-[inset_0_0_0_1px_rgb(59,113,202)] focus:outline-none dark:border-neutral-600 dark:text-neutral-200 dark:placeholder:text-neutral-200 dark:focus:border-primary"
              placeholder="Search"
              aria-label="Search"
              aria-describedby="button-addon1" />
          </div>
        </div>
        <div 
          data-te-datatable-init 
          data-te-class-color="bg-neutral dark:bg-neutral-800"
          id="datatable"
        >
          <table>
            <thead>
              <tr>
                <th>Full Name</th>
                <th>Email</th>
                <th>Checkin Date/Time</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($checkins as $checkin)
                <tr>
                  <td>
                    {{ $checkin->user->name }}
                  </td>
                  <td>
                    {{ $checkin->user->email }}
                  </td>
                  <td>
                    {{ Carbon\Carbon::parse($checkin->created_at)->format('d/m/Y H:i:s') }}
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
</x-app-layout>
