<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ItemController extends Controller
{
    private function getItems(): array
    {
        $items = [
            1 => [
                'id' => 1,
                'title' => 'حقيبة لابتوب سوداء',
                'type' => 'lost',
                'status' => 'open',
                'category' => 'إلكترونيات وحقائب',
                'location' => 'مبنى كلية تكنولوجيا المعلومات - الطابق الثاني، قاعة 204',
                'date_label' => 'اليوم - 11:30 صباحاً',
                'reporter_name' => 'سارة المنصور',
                'contact_info' => 'sara.m@university.edu.jo',
                'description' => 'حقيبة ظهر سوداء بداخلها شاحن لابتوب ومفكرة جامعية زرقاء.',
                'resolution_note' => null,
            ],
            2 => [
                'id' => 2,
                'title' => 'ميدالية مفاتيح مع فلاش USB',
                'type' => 'found',
                'status' => 'open',
                'category' => 'مفاتيح ومتعلقات شخصية',
                'location' => 'المكتبة الرئيسية - طاولة المطالعة القريبة من المدخل',
                'date_label' => 'أمس - 02:15 ظهراً',
                'reporter_name' => 'أحمد العبدالله',
                'contact_info' => 'ahmad.a@university.edu.jo',
                'description' => 'مجموعة مفاتيح معدنية مع فلاش ذاكرة فضي سعة 32GB.',
                'resolution_note' => null,
            ],
            3 => [
                'id' => 3,
                'title' => 'بطاقة هوية جامعية',
                'type' => 'found',
                'status' => 'resolved',
                'category' => 'بطاقات ووثائق',
                'location' => 'كافتيريا الطلاب الرئيسية - جهة المقاعد الخارجية',
                'date_label' => 'قبل يومين',
                'reporter_name' => 'ليث الحسن',
                'contact_info' => 'laith.h@university.edu.jo',
                'description' => 'بطاقة طالب جامعية تم العثور عليها قرب الطاولات.',
                'resolution_note' => 'انوجدت وتم تسليمها لصاحبها بعد التحقق من البيانات.',
            ],
            4 => [
                'id' => 4,
                'title' => 'سماعات رأس لاسلكية بيضاء',
                'type' => 'lost',
                'status' => 'open',
                'category' => 'إلكترونيات',
                'location' => 'مختبر الحاسوب رقم 3 - مبنى الهندسة',
                'date_label' => 'قبل 3 أيام',
                'reporter_name' => 'نور الدين',
                'contact_info' => 'nour.d@university.edu.jo',
                'description' => 'علبة سماعات بيضاء داخل غلاف سيليكون رمادي.',
                'resolution_note' => null,
            ],
        ];

        return $items;
    }

    public function home()
    {
        $items = $this->getItems();
        $recentItems = array_slice($items, 0, 3, true);

        $totalCount = count($items);
        $lostCount = 0;
        $foundCount = 0;
        $resolvedCount = 0;

        foreach ($items as $item) {
            if ($item['type'] === 'lost' && $item['status'] === 'open') {
                $lostCount++;
            } elseif ($item['type'] === 'found' && $item['status'] === 'open') {
                $foundCount++;
            }

            if ($item['status'] === 'resolved') {
                $resolvedCount++;
            }
        }

        return view('home', [
            'recentItems' => $recentItems,
            'totalCount' => $totalCount,
            'lostCount' => $lostCount,
            'foundCount' => $foundCount,
            'resolvedCount' => $resolvedCount,
        ]);
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $type = (string) $request->query('type', 'all');
        $allItems = $this->getItems();
        $filtered = [];

        foreach ($allItems as $item) {
            if ($type !== 'all' && $item['type'] !== $type) {
                continue;
            }

            if ($search !== '') {
                $haystack = mb_strtolower($item['title'] . ' ' . $item['description'] . ' ' . $item['category']);
                if (!str_contains($haystack, mb_strtolower($search))) {
                    continue;
                }
            }

            $filtered[] = $item;
        }

        return view('items.index', [
            'items' => $filtered,
        ]);
    }

    public function create(Request $request)
    {
        $typeParam = $request->query('type');
        $defaultType = ($typeParam === 'lost' || $typeParam === 'found') ? $typeParam : 'lost';

        return view('items.create', [
            'defaultType' => $defaultType,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:150'],
            'type' => ['required', 'in:lost,found'],
            'category' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'min:2', 'max:250'],
            'reporter_name' => ['required', 'string', 'min:2', 'max:100'],
            'contact_info' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        return redirect()->route('items.index')
            ->with('status', 'تم استلام بيانات البلاغ بنجاح.');
    }

    public function show(int $id)
    {
        $items = $this->getItems();

        if (!isset($items[$id])) {
            abort(404);
        }

        return view('items.show', [
            'item' => $items[$id],
        ]);
    }

    public function markFound(Request $request, int $id)
    {
        $items = $this->getItems();

        if (!isset($items[$id])) {
            abort(404);
        }

        return redirect()->route('items.show', $id)
            ->with('status', 'تم تأكيد العثور على الغرض.');
    }
}