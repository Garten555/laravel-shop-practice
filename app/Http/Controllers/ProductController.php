<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Отображение списка товаров из базы данных
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Получаем все товары из базы данных
        // Сортируем по дате создания (новые сначала)
        $products = Product::orderBy('created_at', 'desc')->get();

        return view('products.index', compact('products'));
    }

    /**
     * Показать форму для создания нового товара
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Сохранить новый товар в базу данных
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Валидация данных
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'amount' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
        ], [
            'name.required' => 'Название товара обязательно для заполнения',
            'name.max' => 'Название не должно превышать 255 символов',
            'price.required' => 'Цена товара обязательна для заполнения',
            'price.integer' => 'Цена должна быть целым числом',
            'price.min' => 'Цена не может быть отрицательной',
            'amount.integer' => 'Количество должно быть целым числом',
            'amount.min' => 'Количество не может быть отрицательным',
            'image.image' => 'Файл должен быть изображением',
            'image.mimes' => 'Поддерживаемые форматы: jpeg, jpg, png, gif, webp',
            'image.max' => 'Размер изображения не должен превышать 2MB',
        ]);

        // Обработка загрузки изображения
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        // Создаем новый товар
        Product::create($validated);

        // Перенаправляем с сообщением об успехе
        return redirect()->route('products.index')
            ->with('success', 'Товар успешно добавлен!');
    }

    /**
     * Показать детальную информацию о товаре
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Находим товар по ID или возвращаем 404
        $product = Product::findOrFail($id);

        return view('products.show', compact('product'));
    }

    /**
     * Показать форму для редактирования товара
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Обновить товар в базе данных
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // Валидация данных
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|integer|min:0',
            'amount' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
        ], [
            'name.required' => 'Название товара обязательно для заполнения',
            'name.max' => 'Название не должно превышать 255 символов',
            'price.required' => 'Цена товара обязательна для заполнения',
            'price.integer' => 'Цена должна быть целым числом',
            'price.min' => 'Цена не может быть отрицательной',
            'amount.integer' => 'Количество должно быть целым числом',
            'amount.min' => 'Количество не может быть отрицательным',
            'image.image' => 'Файл должен быть изображением',
            'image.mimes' => 'Поддерживаемые форматы: jpeg, jpg, png, gif, webp',
            'image.max' => 'Размер изображения не должен превышать 2MB',
        ]);

        // Находим товар
        $product = Product::findOrFail($id);

        // Обработка загрузки нового изображения
        if ($request->hasFile('image')) {
            // Удаляем старое изображение, если оно есть
            if ($product->image && \Storage::disk('public')->exists($product->image)) {
                \Storage::disk('public')->delete($product->image);
            }
            
            // Сохраняем новое изображение
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        // Обновляем товар
        $product->update($validated);

        // Перенаправляем с сообщением об успехе
        return redirect()->route('products.index')
            ->with('success', 'Товар успешно обновлен!');
    }

    /**
     * Удалить товар из базы данных
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        // Находим и удаляем товар
        $product = Product::findOrFail($id);
        $product->delete();

        // Перенаправляем с сообщением об успехе
        return redirect()->route('products.index')
            ->with('success', 'Товар успешно удален!');
    }
}

