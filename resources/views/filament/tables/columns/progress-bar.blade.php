<div class="w-full">
    <div class="flex items-center gap-2">
        <div class="flex-1 bg-gray-200 rounded-full h-2.5">
            <div 
                class="h-2.5 rounded-full transition-all duration-300"
                style="width: {{ min(100, max(0, $percentage)) }}%; background-color: {{ 
                    $percentage >= 100 ? '#ef4444' : 
                    ($percentage >= 80 ? '#f59e0b' : '#22c55e') 
                }};"
            ></div>
        </div>
        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
            {{ $label ?? number_format($percentage, 1) }}%
        </span>
    </div>
</div>


