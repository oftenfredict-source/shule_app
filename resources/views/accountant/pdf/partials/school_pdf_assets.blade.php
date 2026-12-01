@php
    if (!function_exists('accountantPdfSmartBase64')) {
        function accountantPdfSmartBase64($path) {
            if (!$path) {
                return null;
            }
            $path = ltrim((string) $path, '/');
            $base = base_path();
            $parent = dirname($base);
            $possibilities = [
                public_path($path),
                public_path('uploads/' . $path),
                public_path('logos/' . basename($path)),
                $parent . '/public_html/' . $path,
                $parent . '/public_html/uploads/' . $path,
                $parent . '/public_html/logos/' . basename($path),
            ];
            if (isset($_SERVER['DOCUMENT_ROOT'])) {
                $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\');
                $possibilities[] = $docRoot . '/' . $path;
                $possibilities[] = $docRoot . '/uploads/' . $path;
                $possibilities[] = $docRoot . '/logos/' . basename($path);
            }
            $possibilities[] = base_path($path);
            $possibilities[] = base_path('public/' . $path);
            $possibilities[] = base_path('public/logos/' . basename($path));

            foreach ($possibilities as $fullPath) {
                if (@file_exists($fullPath) && is_file($fullPath)) {
                    try {
                        $data = base64_encode(file_get_contents($fullPath));
                        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION) ?: 'png');
                        if ($ext === 'jpg') {
                            $ext = 'jpeg';
                        }
                        return 'data:image/' . $ext . ';base64,' . $data;
                    } catch (\Throwable $e) {
                    }
                }
            }

            return null;
        }
    }

    if (!function_exists('accountantPdfSchoolAssets')) {
        function accountantPdfSchoolAssets($school): array {
            return [
                'schoolLogoBase64' => accountantPdfSmartBase64($school->school_logo ?? ''),
                'schoolOrgLogoBase64' => !empty($school->is_under_organization)
                    ? accountantPdfSmartBase64($school->organization_logo ?? '')
                    : null,
                'schoolStampBase64' => accountantPdfSmartBase64($school->school_stamp ?? ''),
                'schoolSignBase64' => accountantPdfSmartBase64($school->school_signature ?? ''),
                'schoolPhones' => method_exists($school, 'formattedPhones')
                    ? $school->formattedPhones()
                    : ($school->phone ?? ''),
            ];
        }
    }

    // Ensure helpers are registered; callers extract() themselves in the same view scope.
@endphp
