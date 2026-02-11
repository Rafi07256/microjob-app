// app/Http/Controllers/CategoryController.php
public function store(Request $request) {
    $request->validate(['name' => 'required']);
    \App\Models\Category::create(['name' => $request->name]);
    return back()->with('success', 'Category added!');
}