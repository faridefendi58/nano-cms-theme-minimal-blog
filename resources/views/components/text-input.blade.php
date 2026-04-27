@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 dark:border-white/10 dark:bg-gray-800 dark:text-gray-100 dark:placeholder-gray-500 focus:border-amber-500 focus:ring-amber-500 dark:focus:border-amber-400 dark:focus:ring-amber-400 rounded-md shadow-sm']) }}>
