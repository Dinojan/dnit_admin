<?php
namespace App\Helper;

class View
{
    private static $sections = [];
    private static $sectionStack = [];
    private static $stacks = [];

    /**
     * Render a view file
     */
    public static function render($view, $data = [])
    {
        $viewPath = __DIR__ . "/../views/" . str_replace('.', '/', $view) . ".php";

        if (!file_exists($viewPath)) {
            throw new \Exception("View not found: {$view}");
        }

        extract($data);
        // Get raw view content
        $content = file_get_contents($viewPath);

        // Check for @extends
        if (preg_match('/@extends\s*\([\'"](.+)[\'"]\)/', $content, $matches)) {
            $layout = $matches[1];
            $content = preg_replace('/@extends\s*\([\'"].+[\'"]\)/', '', $content);
        } else {
            $layout = null;
        }

        // Compile child view
        $compiled = self::compileBlade($content);
        ob_start();
        eval('?>' . $compiled);
        $childContent = ob_get_clean();

        // If layout exists, pass child content to layout
        if ($layout) {
            $data = array_merge($data, ['childContent' => $childContent]);
            self::render($layout, $data);
        } else {
            echo $childContent;
        }
    }

    /**
     * Compile Blade-like directives
     */
    private static function compileBlade($content)
    {
        // Variables: {{ $var }}
       $content = preg_replace('/\{\{\s*(.+?)\s*\}\}/', '<?= htmlspecialchars($1, ENT_QUOTES, \'UTF-8\') ?>', $content);

        // @include('view', ['vars'=>...])
        $content = preg_replace_callback('/@include\s*\([\'"](.+?)[\'"](,\s*(.+?))?\)/', function($matches){
            $view = $matches[1];
            $vars = $matches[3] ?? '[]';
            return "<?php \\App\\Helper\\View::render('$view', $vars); ?>";
        }, $content);

        // @section('name') ... @endsection
        $content = preg_replace('/@section\s*\([\'"](.+)[\'"]\)/', '<?php \\App\\Helper\\View::startSection("$1"); ?>', $content);
        $content = preg_replace('/@endsection/', '<?php \\App\\Helper\\View::endSection(); ?>', $content);

        // @yield('name')
        $content = preg_replace('/@yield\s*\([\'"](.+)[\'"]\)/', '<?php echo \\App\\Helper\\View::yieldSection("$1"); ?>', $content);

        // @push('name') ... @endpush
        $content = preg_replace('/@push\s*\([\'"](.+)[\'"]\)/', '<?php \\App\\Helper\\View::startPush("$1"); ?>', $content);
        $content = preg_replace('/@endpush/', '<?php \\App\\Helper\\View::endPush(); ?>', $content);

        // @stack('name')
        $content = preg_replace('/@stack\s*\([\'"](.+)[\'"]\)/', '<?php echo \\App\\Helper\\View::stack("$1"); ?>', $content);

        // @if, @elseif, @else, @endif
        $content = preg_replace('/@if\s*\((.+)\)/', '<?php if($1): ?>', $content);
        $content = preg_replace('/@elseif\s*\((.+)\)/', '<?php elseif($1): ?>', $content);
        $content = preg_replace('/@else/', '<?php else: ?>', $content);
        $content = preg_replace('/@endif/', '<?php endif; ?>', $content);

        // @foreach, @endforeach
        $content = preg_replace('/@foreach\s*\((.+)\)/', '<?php foreach($1): ?>', $content);
        $content = preg_replace('/@endforeach/', '<?php endforeach; ?>', $content);

        return $content;
    }

    // --- Section Methods ---
    public static function startSection($name)
    {
        self::$sectionStack[] = $name;
        ob_start();
    }

    public static function endSection()
    {
        $name = array_pop(self::$sectionStack);
        self::$sections[$name] = ob_get_clean();
    }

    public static function yieldSection($name)
    {
        return self::$sections[$name] ?? '';
    }

    // --- Stack Methods ---
    public static function startPush($name)
    {
        self::$sectionStack[] = $name;
        ob_start();
    }

    public static function endPush()
    {
        $name = array_pop(self::$sectionStack);
        self::$stacks[$name][] = ob_get_clean();
    }

    public static function stack($name)
    {
        return implode("\n", self::$stacks[$name] ?? []);
    }
}
