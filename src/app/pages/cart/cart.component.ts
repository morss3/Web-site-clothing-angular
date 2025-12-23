import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { RouterModule } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { CartService } from '../../core/services/cart.service';
import { CartItem } from '../../models/cart.model';
import { AuthService } from '../../core/services/auth.service';
import { HeaderComponent } from '../../components/header/header.component';
import { FooterComponent } from '../../components/footer/footer.component';

@Component({
  selector: 'app-cart',
  standalone: true,
  imports: [CommonModule, RouterModule, FormsModule, HeaderComponent, FooterComponent],
  templateUrl: './cart.component.html',
  styleUrls: ['./cart.component.css']
})
export class CartComponent implements OnInit {
  cartItems: CartItem[] = [];
  cartTotal = 0;
  loading = false;
  updatingItems = new Set<number>(); // Для отслеживания обновляемых товаров
  
  // Для вычисления скидки
  originalTotal = 0;
  discountTotal = 0;

  errorMessage='';

  constructor(
    private cartService: CartService,
    private authService: AuthService
  ) {}

  ngOnInit(): void {
    this.loadCart();
  }

  loadCart(): void {
    this.cartService.cartItems$.subscribe(items => {
      this.cartItems = items;
      this.calculateTotals();
    });
    
    this.cartService.cartTotal$.subscribe(total => {
      this.cartTotal = total;
    });
  }

  calculateTotals(): void {
    this.originalTotal = this.cartItems.reduce((total, item) => {
      return total + (item.price * item.quantity);
    }, 0);
    
    this.discountTotal = this.cartItems.reduce((total, item) => {
      if (item.discount_price) {
        return total + ((item.price - item.discount_price) * item.quantity);
      }
      return total;
    }, 0);
  }

  // increaseQuantity(item: CartItem): void {
  //   if (item.quantity < item.available_size_quantity) {
  //     this.updateQuantity(item.cart_item_id, item.quantity + 1);
  //   }
  // }

  // decreaseQuantity(item: CartItem): void {
  //   if (item.quantity > 1) {
  //     this.updateQuantity(item.cart_item_id, item.quantity - 1);
  //   }
  // }

  // updateQuantity(cartItemId: number, quantity: number): void {
  //   this.updatingItems.add(cartItemId);
  //   this.cartService.updateCartItem({ cart_item_id: cartItemId, quantity }).subscribe({
  //     next: () => {
  //       this.updatingItems.delete(cartItemId);
  //     },
  //     error: () => {
  //       this.updatingItems.delete(cartItemId);
  //     }
  //   });
  // }

  increaseQuantity(item: CartItem): void {
    const currentQuantity = this.toNumber(item.quantity); // Преобразуем в число
    const availableQuantity = this.toNumber(item.available_size_quantity); // Преобразуем в число
    
    if (currentQuantity < availableQuantity) {
      const newQuantity = currentQuantity + 1;
      this.updateQuantity(item.cart_item_id, newQuantity);
    }
  }

  decreaseQuantity(item: CartItem): void {
    const currentQuantity = this.toNumber(item.quantity); // Преобразуем в число
    if (currentQuantity > 1) {
      const newQuantity = currentQuantity - 1;
      this.updateQuantity(item.cart_item_id, newQuantity);
    } else if (currentQuantity === 1) {
      // Если количество = 1, уменьшение удаляет товар
      this.removeItem(item.cart_item_id);
    }
  }

  updateQuantity(cartItemId: number, quantity: number): void {
    quantity = this.toNumber(quantity);
    if (isNaN(quantity) || quantity < 1) {
      this.errorMessage = 'Некорректное количество';
      return;
    }
    this.updatingItems.add(cartItemId);
    this.errorMessage = '';
    
    this.cartService.updateCartItem({ 
      cart_item_id: cartItemId, 
      quantity: quantity 
    }).subscribe({
      next: () => {
        this.updatingItems.delete(cartItemId);
      },
      error: (error) => {
        this.updatingItems.delete(cartItemId);
        this.errorMessage = error.message || 'Ошибка при обновлении количества';
      }
    });
  }
  removeItem(cartItemId: number): void {
    if (confirm('Удалить товар из корзины?')) {
      this.cartService.removeFromCart(cartItemId).subscribe();
    }
  }

  clearCart(): void {
    if (confirm('Очистить всю корзину?')) {
      this.cartService.clearCart().subscribe();
    }
  }

  getItemTotal(item: CartItem): number {
    const price = item.discount_price || item.price;
    return price * Number(item.quantity);
  }

  formatPrice(price: number): string {
    return new Intl.NumberFormat('ru-RU', {
      style: 'currency',
      currency: 'RUB',
      minimumFractionDigits: 0,
      maximumFractionDigits: 2
    }).format(price);
  }

  isAuthenticated(): boolean {
    return this.authService.isLoggedIn();
  }
  // Вспомогательная функция для гарантированного преобразования в число
  toNumber(value: any): number {
    const num = Number(value);
    return isNaN(num) ? 0 : num;
  }
}