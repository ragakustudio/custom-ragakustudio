<nav class="bg-white border-b border-gray-200">

  <div class="max-w-[1440px] mx-auto px-4 lg:px-6 h-[72px] flex items-center justify-between">

    {{-- LEFT: Logo --}}
    <div class="flex items-center gap-3">
      <img src="{{ asset('images/full-logo-colored.png') }}" alt="Ragaku" class="h-9 w-auto">
    </div>


    {{-- CENTER: Menu --}}
    <ul class="hidden md:flex items-center gap-12 text-sm">

      <li class="relative text-gray-900 font-medium">
        Home
        <span class="absolute -bottom-[6px] left-0 w-full h-[2px] bg-black rounded-full"></span>
      </li>

      <li class="text-gray-500 hover:text-gray-900 transition">
        Case Study
      </li>

    </ul>


    {{-- RIGHT --}}
    <div class="flex items-center gap-6">

      {{-- Icons --}}
      <div class="hidden md:flex items-center gap-5 text-gray-400">

        <a href="https://www.linkedin.com/company/ragaku-studio" target="_blank"
          class="hover:text-black transition [&>svg]:w-5 [&>svg]:h-5 hover:[&>svg]:scale-110">
          {!! file_get_contents(public_path('icons/linkedin.svg')) !!}
        </a>

        <a href="https://www.instagram.com/ragakustudio/" target="_blank"
          class="hover:text-black transition [&>svg]:w-5 [&>svg]:h-5 hover:[&>svg]:scale-110">
          {!! file_get_contents(public_path('icons/instagram.svg')) !!}
        </a>

        <a href="https://www.behance.net/ragakustudio" target="_blank"
          class="hover:text-black transition [&>svg]:w-5 [&>svg]:h-5 hover:[&>svg]:scale-110">
          {!! file_get_contents(public_path('icons/behance.svg')) !!}
        </a>

        <a href="https://dribbble.com/ragakustudio" target="_blank"
          class="hover:text-black transition [&>svg]:w-5 [&>svg]:h-5 hover:[&>svg]:scale-110">
          {!! file_get_contents(public_path('icons/dribbble.svg')) !!}
        </a>

      </div>


      {{-- CTA --}}
      <a href="#"
        class="inline-flex items-center bg-black text-white px-6 py-3 rounded-full text-sm font-medium
               shadow-sm hover:opacity-90 transition">
        Mari Berkolaborasi →
      </a>

    </div>

  </div>

</nav>