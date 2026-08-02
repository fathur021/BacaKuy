<div class="flex h-screen w-56 flex-col justify-between border-e border-gray-700 bg-gray-900 text-white">
  <div class="px-4 py-6">
    <span class="ml-4 flex items-center gap-1">
      <svg class="h-7 w-7 text-indigo-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M19.875 6.27a2.225 2.225 0 0 1 1.125 1.948v7.284c0 .809 -.443 1.555 -1.158 1.948l-6.75 4.27a2.269 2.269 0 0 1 -2.184 0l-6.75 -4.27a2.225 2.225 0 0 1 -1.158 -1.948v-7.285c0 -.809 .443 -1.554 1.158 -1.947l6.75 -3.98a2.33 2.33 0 0 1 2.25 0l6.75 3.98h-.033" />
        <path d="M9 16v-8l3 5l3 -5v8" />
      </svg>
      <span class="text-xl font-medium tracking-wider">mulio<span class="font-extrabold text-indigo-400">node</span></span>
    </span>

    <ul class="mt-6 space-y-1">
      <li>
        <a href="{{ route('dashboard') }}" class="block rounded-lg px-4 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}"> Dashboard </a>
      </li>

      <li>
        <a href="{{ route('posts.index') }}" class="block rounded-lg px-4 py-2 text-sm font-medium {{ request()->routeIs('posts.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}"> Posts </a>
      </li>

      <li>
        <a href="{{ route('categories.index') }}" class="block rounded-lg px-4 py-2 text-sm font-medium {{ request()->routeIs('categories.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white' }}"> Categories </a>
      </li>
    </ul>
  </div>

  <div class="sticky inset-x-0 bottom-0 border-t border-gray-700">
    <a href="#" class="flex items-center gap-2 bg-gray-900 p-4 hover:bg-gray-800">
      <img alt="" src="https://images.unsplash.com/photo-1600486913747-55e5470d6f40?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1770&q=80" class="h-10 w-10 rounded-full object-cover" />

      <div>
        <p class="text-xs">
          <strong class="block font-medium text-white"> Eric Frusciante </strong>

          <span class="text-gray-400"> eric@frusciante.com </span>
        </p>
      </div>
    </a>
  </div>
</div>
