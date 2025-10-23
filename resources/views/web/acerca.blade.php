<x-app-layout>
  

  {{-- Hero breve --}}
  <section class="rounded-2xl bg-gradient-to-br from-indigo-50 to-white border p-6 md:p-10">
    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900">Biblioteca Digital</h1>
    <p class="mt-3 text-slate-600 max-w-3xl">
      Proyecto académico construido con Laravel + Tailwind, con autenticación, roles, y busquedas y seguridad web
      mediante repositorios y casos de uso. El objetivo es aprender buenas prácticas del desarrollo web mientras desarrollamos una app real.
    </p>
    <div class="mt-6 flex gap-3">
      <a href="{{ route('books.index') }}" class="rounded-lg bg-slate-900 text-white px-4 py-2 hover:bg-black">Ver catálogo</a>
      <a href="https://github.com/AdrianFMz/BibliotecaDigital" target="_blank" class="rounded-lg border px-4 py-2 hover:bg-slate-100">Repositorio</a>
    </div>
  </section>

  {{-- Secciones clave --}}
  <section class="mt-10 grid md:grid-cols-3 gap-6">
    <div class="rounded-xl border bg-white p-5">
      <h3 class="font-semibold">Arquitectura por capas</h3>
      <p class="mt-2 text-sm text-gray-600">
        Dominio (interfaces), Aplicación (casos de uso), e Infraestructura (Eloquent).
        Los controladores nunca tocan Eloquent directo: usan casos de uso → repositorios.
      </p>
      <ul class="mt-3 text-sm text-gray-600 list-disc pl-5">
        <li><code>app/Domain</code>: interfaces</li>
        <li><code>app/Application</code>: casos de uso y DTOs</li>
        <li><code>app/Infrastructure</code>: Eloquent (Modelos/Repos)</li>
      </ul>
    </div>

    <div class="rounded-xl border bg-white p-5">
      <h3 class="font-semibold">Tecnologías</h3>
      <ul class="mt-2 text-sm text-gray-600 space-y-1">
        <li>Laravel 12 + Breeze</li>
        <li>Spatie Roles & Permissions</li>
        <li>TailwindCSS + Vite</li>
        <li>MySQL (XAMPP)</li>
      </ul>
    </div>

    <div class="rounded-xl border bg-white p-5">
      <h3 class="font-semibold">Objetivos de aprendizaje</h3>
      <ul class="mt-2 text-sm text-gray-600 list-disc pl-5">
        <li>Autenticación, verificación y recuperación de contraseña</li>
        <li>Autorización por roles / policies</li>
        <li>Repositorios y casos de uso</li>
        <li>Buenas prácticas de UI con Tailwind</li>
      </ul>
    </div>
  </section>

  

  

  {{-- CTA final --}}
  <section class="mt-10 text-center">
    <a href="{{ route('register') }}" class="inline-flex items-center rounded-lg bg-indigo-600 text-white px-5 py-2.5 font-medium hover:bg-indigo-700">
      Crear cuenta
    </a>
  </section>
  <br>
</x-app-layout>
