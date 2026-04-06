<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Image Optimization Configuration
    |--------------------------------------------------------------------------
    |
    | This configuration controls how images and PDFs are optimized
    | when uploaded to the Document Management System.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Enable Image Optimization
    |--------------------------------------------------------------------------
    |
    | Set to false to disable image optimization globally
    |
    */
    'enabled' => env('IMAGE_OPTIMIZATION_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Optimization Binaries
    |--------------------------------------------------------------------------
    |
    | Spatie Image Optimizer uses external tools to optimize images.
    | On Windows with Laragon, these tools are typically available.
    | If a binary is not available, it will be skipped gracefully.
    |
    */
    'binaries' => [
        'jpegoptim' => env('JPEGOPTIM_BINARY', null),
        'optipng' => env('OPTIPNG_BINARY', null),
        'pngquant' => env('PNGQUANT_BINARY', null),
        'svgo' => env('SVGO_BINARY', null),
        'gifsicle' => env('GIFSICLE_BINARY', null),
        'cwebp' => env('CWEBP_BINARY', null),
    ],

    /*
    |--------------------------------------------------------------------------
    | JPEG Optimization Options
    |--------------------------------------------------------------------------
    |
    | Options for optimizing JPEG images.
    | Note: Values here are recommendations; actual optimization depends on
    | available external tools on the system.
    |
    */
    'jpeg_options' => [
        'max-quality' => 85,
        'strip-all' => true,    // Remove metadata
        'optimize' => true,      // Progressive JPEG
    ],

    /*
    |--------------------------------------------------------------------------
    | PNG Optimization Options
    |--------------------------------------------------------------------------
    |
    | Options for optimizing PNG images.
    |
    */
    'png_options' => [
        'optimization-level' => 2,  // 0-4, higher = better compression
        'strip-metadata' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | File Type Handling
    |--------------------------------------------------------------------------
    |
    | Which file types should be optimized
    |
    */
    'optimize_types' => [
        'image/jpeg',
        'image/jpg',
        'image/png',
        'image/webp',
        'application/pdf',
    ],

    /*
    |--------------------------------------------------------------------------
    | Compression Levels
    |--------------------------------------------------------------------------
    |
    | Define compression aggressiveness:
    | - 'conservative': Minimal quality loss, larger files
    | - 'balanced': (default) Good balance between size and quality
    | - 'aggressive': Maximum compression, some quality loss
    |
    */
    'compression_level' => env('IMAGE_COMPRESSION_LEVEL', 'balanced'),

    /*
    |--------------------------------------------------------------------------
    | Quality Preservation
    |--------------------------------------------------------------------------
    |
    | Minimum acceptable quality (0-100)
    | Set higher values to preserve more quality at cost of larger files
    |
    */
    'min_quality' => env('IMAGE_MIN_QUALITY', 75),

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    |
    | Log optimization attempts and results
    |
    */
    'log_optimization' => env('LOG_IMAGE_OPTIMIZATION', true),

    /*
    |--------------------------------------------------------------------------
    | Fallback Behavior
    |--------------------------------------------------------------------------
    |
    | If optimization fails, what to do:
    | - 'continue': Use original file (default)
    | - 'error': Throw exception
    |
    */
    'on_failure' => env('OPTIMIZATION_FAILURE', 'continue'),
];
