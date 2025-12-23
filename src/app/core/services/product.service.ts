import { Injectable } from '@angular/core';
import { Observable } from 'rxjs';
import { map } from 'rxjs/operators';
import { ApiService } from './api.service';
import { Product, ProductFilters } from '../../models/product.model';
import { Category } from '../../models/category.model';

export interface ProductsResponse {
  success: boolean;
  products: Product[];
  filters: ProductFilters;
  count: number;
}

export interface CategoriesResponse {
  success: boolean;
  categories: Category[];
}

export interface ProductResponse {
  success: boolean;
  product: Product;
}

@Injectable({
  providedIn: 'root'
})
export class ProductsService {
  constructor(private api: ApiService) {}

  // Получение всех категорий
  getCategories(): Observable<Category[]> {
    return this.api.get<CategoriesResponse>('categories.php').pipe(
      map(response => response.categories)
    );
  }

  // Получение товаров с фильтрами
  getProducts(filters: ProductFilters = {}): Observable<ProductsResponse> {
    const params: any = {};
    
    if (filters.category_id) {
      params.category_id = filters.category_id;
    }
    
    if (filters.in_stock) {
      params.in_stock = 'true';
    }
    
    if (filters.search && filters.search.length >= 2) {
      params.search = filters.search;
    }
    
    return this.api.get<ProductsResponse>('products.php', params);
  }

  // Получение товара по ID
  getProductById(id: number): Observable<Product> {
    return this.api.get<ProductResponse>('product.php', { id }).pipe(
      map(response => response.product)
    );
  }

  // Поиск товаров
  searchProducts(query: string): Observable<Product[]> {
    return this.getProducts({ search: query }).pipe(
      map(response => response.products)
    );
  }

  // Получение товаров по категории
  getProductsByCategory(categoryId: number, inStock?: boolean): Observable<Product[]> {
    return this.getProducts({ category_id: categoryId, in_stock: inStock }).pipe(
      map(response => response.products)
    );
  }
}