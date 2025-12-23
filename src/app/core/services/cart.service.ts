import { Injectable, inject } from '@angular/core';
import { BehaviorSubject, Observable } from 'rxjs';
import { map, tap } from 'rxjs/operators';
import { ApiService } from './api.service';
import { CartItem, CartResponse, AddToCartRequest, UpdateCartRequest } from '../../models/cart.model';

export interface CartCountResponse {
  success: boolean;
  total_items: number;
  has_items: boolean;
}

export interface CartOperationResponse {
  success: boolean;
  message: string;
  action?: string;
  cart_total_items?: number;
  quantity?: number;
}

@Injectable({
  providedIn: 'root'
})
export class CartService {
  private api = inject(ApiService);
  
  private cartItemsSubject = new BehaviorSubject<CartItem[]>([]);
  public cartItems$ = this.cartItemsSubject.asObservable();
  
  private cartTotalSubject = new BehaviorSubject<number>(0);
  public cartTotal$ = this.cartTotalSubject.asObservable();
  
  private cartCountSubject = new BehaviorSubject<number>(0);
  public cartCount$ = this.cartCountSubject.asObservable();

  constructor() {
    // Загружаем корзину при инициализации
    this.loadCart();
  }

  // Загрузка корзины
  // loadCart(): void {
  //   this.api.get<CartResponse>('cart/get.php').subscribe({
  //     next: (response) => {
  //       this.cartItemsSubject.next(response.items);
  //       this.cartTotalSubject.next(response.summary.total_price);
  //       this.cartCountSubject.next(response.summary.total_items);
  //     },
  //     error: () => {
  //       this.clearCart();
  //     }
  //   });
  // }
// Обновляем loadCart для лучшей обработки ошибок
    loadCart(): void {
      this.api.get<CartResponse>('cart/get.php').subscribe({
        next: (response) => {
          if (response.success) {
            this.cartItemsSubject.next(response.items);
            this.cartTotalSubject.next(response.summary.total_price);
            this.cartCountSubject.next(response.summary.total_items);
          } else {
            this.clearLocalCart();
          }
        },
        error: (error) => {
          console.error('Cart load error:', error);
          this.clearLocalCart();
        }
      });
    }
    private clearLocalCart(): void {
      this.cartItemsSubject.next([]);
      this.cartTotalSubject.next(0);
      this.cartCountSubject.next(0);
    }
  // Добавление товара в корзину
  addToCart(request: AddToCartRequest): Observable<CartOperationResponse> {
    return this.api.post<CartOperationResponse>('cart/add.php', request).pipe(
      tap(response => {
        if (response.success) {
          this.loadCart(); // Перезагружаем корзину
        }
      })
    );
  }

  // Обновление количества товара
  updateCartItem(request: UpdateCartRequest): Observable<CartOperationResponse> {
    // Гарантируем, что quantity - число
    const validatedRequest = {
      cart_item_id: Number(request.cart_item_id),
      quantity: Number(request.quantity)
    };
    return this.api.put<CartOperationResponse>('cart/update.php', validatedRequest).pipe(
      tap(response => {
        if (response.success) {
          this.loadCart();
        }
      })
    );
  }

  // Удаление товара из корзины
  removeFromCart(cartItemId: number): Observable<CartOperationResponse> {
    return this.api.delete<CartOperationResponse>('cart/remove.php', { cart_item_id: cartItemId }).pipe(
      tap(response => {
        if (response.success) {
          this.loadCart();
        }
      })
    );
  }

  // Очистка корзины
  clearCart(): Observable<CartOperationResponse> {
    return this.api.delete<CartOperationResponse>('cart/clear.php').pipe(
      tap(response => {
        if (response.success) {
          this.cartItemsSubject.next([]);
          this.cartTotalSubject.next(0);
          this.cartCountSubject.next(0);
        }
      })
    );
  }

  // Получение количества товаров в корзине (быстрый запрос)
  getCartCount(): Observable<number> {
    return this.api.get<CartCountResponse>('cart/count.php').pipe(
      map(response => response.total_items),
      tap(count => this.cartCountSubject.next(count))
    );
  }

  // Получение текущей корзины (синхронно)
  getCartItemsSync(): CartItem[] {
    return this.cartItemsSubject.value;
  }

  // Получение общей суммы (синхронно)
  getCartTotalSync(): number {
    return this.cartTotalSubject.value;
  }

  // Получение количества товаров (синхронно)
  getCartCountSync(): number {
    return this.cartCountSubject.value;
  }

  // Пересчет общей суммы
  calculateTotal(items: CartItem[]): number {
    return items.reduce((total, item) => {
      const price = item.discount_price || item.price;
      return total + (price * item.quantity);
    }, 0);
  }

  // Проверка, пуста ли корзина
  isEmpty(): boolean {
    return this.cartItemsSubject.value.length === 0;
  }
  // Сброс корзины при смене пользователя
  resetCart(): void {
    this.cartItemsSubject.next([]);
    this.cartTotalSubject.next(0);
    this.cartCountSubject.next(0);
    
    // Загружаем новую корзину (гостевую)
    this.loadCart();
  }
}