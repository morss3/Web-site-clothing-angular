import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { RouterModule, Router } from '@angular/router';
import { CartService } from '../../core/services/cart.service';
import { OrdersService } from '../../core/services/orders.service';
import { Address, CheckoutRequest } from '../../models/order.model';
import { CartItem } from '../../models/cart.model';
import { HeaderComponent } from '../../components/header/header.component';
import { FooterComponent } from '../../components/footer/footer.component';

@Component({
  selector: 'app-checkout',
  standalone: true,
  imports: [CommonModule, FormsModule, RouterModule, HeaderComponent, FooterComponent],
  templateUrl: './checkout.component.html',
  styleUrls: ['./checkout.component.css']
})
export class CheckoutComponent implements OnInit {
  cartItems: CartItem[] = [];
  cartTotal = 0;
  
  addresses: Address[] = [];
  selectedAddressId: number | null = null;
  
  paymentMethod = 'cash';
  notes = '';
  
  loading = false;
  loadingAddresses = false;
  errorMessage = '';
  successMessage = '';
  
  showAddressForm = false;
  newAddress: Omit<Address, 'address_id'> = {
    country: 'Россия',
    city: '',
    street: '',
    house_number: '',
    apartment: '',
    postal_code: '',
    is_default: false
  };

  constructor(
    private cartService: CartService,
    private ordersService: OrdersService,
    private router: Router
  ) {}

  ngOnInit(): void {
    this.loadCartData();
    this.loadAddresses();
  }

  loadCartData(): void {
    this.cartService.cartItems$.subscribe(items => {
      this.cartItems = items;
      if (items.length === 0) {
        this.router.navigate(['/cart']);
      }
    });
    
    this.cartService.cartTotal$.subscribe(total => {
      this.cartTotal = total;
    });
  }

  loadAddresses(): void {
    this.loadingAddresses = true;
    this.ordersService.getAddresses().subscribe({
      next: (addresses) => {
        this.addresses = addresses;
        if (addresses.length > 0) {
          const defaultAddress = addresses.find(addr => addr.is_default);
          this.selectedAddressId = defaultAddress ? defaultAddress.address_id : addresses[0].address_id;
        }
        this.loadingAddresses = false;
      },
      error: (error) => {
        this.errorMessage = 'Ошибка при загрузке адресов';
        this.loadingAddresses = false;
        console.error(error);
      }
    });
  }

  formatPrice(price: number): string {
    return new Intl.NumberFormat('ru-RU', {
      style: 'currency',
      currency: 'RUB',
      minimumFractionDigits: 0,
      maximumFractionDigits: 2
    }).format(price);
  }

  getItemTotal(item: CartItem): number {
    const price = item.discount_price || item.price;
    return price * item.quantity;
  }

  toggleAddressForm(): void {
    this.showAddressForm = !this.showAddressForm;
    if (!this.showAddressForm) {
      this.resetNewAddress();
    }
  }

  resetNewAddress(): void {
    this.newAddress = {
      country: 'Россия',
      city: '',
      street: '',
      house_number: '',
      apartment: '',
      postal_code: '',
      is_default: false
    };
  }

  addNewAddress(): void {
    if (!this.newAddress.country || !this.newAddress.city || 
        !this.newAddress.street || !this.newAddress.house_number) {
      this.errorMessage = 'Заполните все обязательные поля адреса';
      return;
    }

    this.loading = true;
    this.ordersService.addAddress(this.newAddress).subscribe({
      next: (response) => {
        if (response.success) {
          this.showAddressForm = false;
          this.resetNewAddress();
          this.loadAddresses();
          this.selectedAddressId = response.address.address_id;
        }
        this.loading = false;
      },
      error: (error) => {
        this.errorMessage = 'Ошибка при добавлении адреса';
        this.loading = false;
        console.error(error);
      }
    });
  }

  placeOrder(): void {
    if (!this.selectedAddressId) {
      this.errorMessage = 'Выберите адрес доставки';
      return;
    }

    if (!this.paymentMethod) {
      this.errorMessage = 'Выберите способ оплаты';
      return;
    }

    if (this.cartItems.length === 0) {
      this.errorMessage = 'Корзина пуста';
      return;
    }

    const checkoutData: CheckoutRequest = {
      shipping_address_id: this.selectedAddressId,
      payment_method: this.paymentMethod,
      notes: this.notes || undefined
    };

    this.loading = true;
    this.errorMessage = '';
    this.successMessage = '';

    this.ordersService.checkout(checkoutData).subscribe({
      next: (response) => {
        if (response.success) {
          this.successMessage = 'Заказ успешно оформлен!';
          // Очищаем корзину
          this.cartService.clearCart().subscribe();
          
          // Перенаправляем на страницу заказа через 2 секунды
          setTimeout(() => {
            this.router.navigate(['/order', response.order.order_id]);
          }, 2000);
        } else {
          this.errorMessage = 'Ошибка при оформлении заказа';
        }
        this.loading = false;
      },
      error: (error) => {
        this.errorMessage = error.message || 'Ошибка при оформлении заказа';
        this.loading = false;
      }
    });
  }
}