import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule } from '@angular/forms';

import { CartService } from '../../core/services/cart.service';
import { Product, ProductFilters } from '../../models/product.model';
import { AddToCartRequest } from '../../models/cart.model';
import { HeaderComponent } from '../../components/header/header.component';
import { FooterComponent } from '../../components/footer/footer.component';
import { Category } from '../../models/category.model';
import { ProductsService } from '../../core/services/product.service';

@Component({
  selector: 'app-catalog',
  standalone: true,
  imports: [CommonModule, RouterModule, FormsModule, HeaderComponent, FooterComponent],
  templateUrl: './catalog.component.html',
  styleUrls: ['./catalog.component.css']
})
export class CatalogComponent implements OnInit {
  categories: Category[] = [];
  products: Product[] = [];
  filteredProducts: Product[] = [];
  
  loading = false;
  loadingCategories = false;
  errorMessage = '';
  
  // Фильтры
  filters: ProductFilters = {};
  selectedCategoryId: number | null = null;
  inStockOnly = false;
  searchQuery = '';
  
  // Для добавления в корзину
  selectedSizes: { [productId: number]: number | null } = {};
  addingToCart = new Set<number>();

  constructor(
    private productsService: ProductsService,
    private cartService: CartService
  ) {}

  ngOnInit(): void {
    this.loadCategories();
    this.loadProducts();
  }

  loadCategories(): void {
    this.loadingCategories = true;
    this.productsService.getCategories().subscribe({
      next: (categories) => {
        this.categories = categories;
        this.loadingCategories = false;
      },
      error: (error) => {
        this.errorMessage = 'Ошибка при загрузке категорий';
        this.loadingCategories = false;
        console.error(error);
      }
    });
  }

  loadProducts(): void {
    this.loading = true;
    this.errorMessage = '';
    
    this.productsService.getProducts(this.filters).subscribe({
      next: (response) => {
        this.products = response.products;
        this.filteredProducts = [...this.products];
        this.loading = false;
        
        // Инициализируем выбранные размеры
        this.products.forEach(product => {
          if (product.sizes.length > 0 && !this.selectedSizes[product.product_id]) {
            this.selectedSizes[product.product_id] = product.sizes[0].size_id;
          }
        });
      },
      error: (error) => {
        this.errorMessage = 'Ошибка при загрузке товаров';
        this.loading = false;
        console.error(error);
      }
    });
  }

  applyFilters(): void {
    this.filters = {};
    
    if (this.selectedCategoryId) {
      this.filters.category_id = this.selectedCategoryId;
    }
    
    if (this.inStockOnly) {
      this.filters.in_stock = true;
    }
    
    if (this.searchQuery && this.searchQuery.length >= 2) {
      this.filters.search = this.searchQuery;
    }
    
    this.loadProducts();
  }

  clearFilters(): void {
    this.selectedCategoryId = null;
    this.inStockOnly = false;
    this.searchQuery = '';
    this.filters = {};
    this.loadProducts();
  }

  selectCategory(categoryId: number | null): void {
    this.selectedCategoryId = categoryId;
    this.applyFilters();
  }

  formatPrice(price: number): string {
    return new Intl.NumberFormat('ru-RU', {
      style: 'currency',
      currency: 'RUB',
      minimumFractionDigits: 0,
      maximumFractionDigits: 2
    }).format(price);
  }

  selectSize(productId: number, sizeId: number): void {
    this.selectedSizes[productId] = sizeId;
  }

  addToCart(product: Product): void {
    const selectedSizeId = this.selectedSizes[product.product_id];
    
    if (!selectedSizeId) {
      this.errorMessage = 'Выберите размер';
      return;
    }

    const selectedSize = product.sizes.find(size => size.size_id === selectedSizeId);
    if (!selectedSize) {
      this.errorMessage = 'Выбранный размер недоступен';
      return;
    }

    if (selectedSize.quantity === 0) {
      this.errorMessage = 'Товар выбранного размера отсутствует в наличии';
      return;
    }

    this.addingToCart.add(product.product_id);
    this.errorMessage = '';

    const request: AddToCartRequest = {
      product_id: product.product_id,
      size_id: selectedSizeId,
      quantity: 1
    };

    this.cartService.addToCart(request).subscribe({
      next: () => {
        this.addingToCart.delete(product.product_id);
      },
      error: (error) => {
        this.errorMessage = error.message || 'Ошибка при добавлении в корзину';
        this.addingToCart.delete(product.product_id);
      }
    });
  }

  getCategoryName(categoryId: number): string {
    for (const category of this.categories) {
      if (category.category_id === categoryId) {
        return category.name;
      }
      for (const subcategory of category.subcategories) {
        if (subcategory.category_id === categoryId) {
          return `${category.name} - ${subcategory.name}`;
        }
      }
    }
    return '';
  }
}