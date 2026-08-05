<div class="sticky top-0 flex h-screen w-56 shrink-0 flex-col justify-between border-e border-gray-700 bg-gray-900 text-white">
  <div class="px-4 py-6">
    <span class="ml-4 flex items-center gap-1">
      <x-book-logo class="h-7 w-7 text-indigo-400" />
      <span class="text-xl font-medium tracking-wider">Baca<span class="font-extrabold text-indigo-400">Kuy</span></span>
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
    <div class="flex items-center gap-2 bg-gray-900 p-4">
      <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-500 text-sm font-bold text-white">
        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
      </div>

      <div>
        <p class="text-xs">
          <strong class="block font-medium text-white">{{ Auth::user()->name }}</strong>
          <span class="text-gray-400">{{ Auth::user()->email }}</span>
        </p>
      </div>
    </div>
  </div>
</div>
