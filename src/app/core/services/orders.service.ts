import { Injectable, inject } from '@angular/core';
import { Observable } from 'rxjs';
import { map } from 'rxjs/operators';
import { ApiService } from './api.service';
import { Address, Order, CheckoutRequest, CheckoutResponse } from '../../models/order.model';

export interface AddressesResponse {
  success: boolean;
  addresses: Address[];
}

export interface AddressResponse {
  success: boolean;
  message: string;
  address: Address;
}

export interface OrdersResponse {
  success: boolean;
  orders: Order[];
}

export interface OrderResponse {
  success: boolean;
  order: Order;
}

@Injectable({
  providedIn: 'root'
})
export class OrdersService {
  private api = inject(ApiService);

  // Получение адресов доставки
  getAddresses(): Observable<Address[]> {
    return this.api.get<AddressesResponse>('addresses.php').pipe(
      map(response => response.addresses)
    );
  }

  // Добавление адреса
  addAddress(address: Omit<Address, 'address_id' | 'is_default'> & { is_default?: boolean }): Observable<AddressResponse> {
    return this.api.post<AddressResponse>('addresses.php', address);
  }

  // Обновление адреса
  updateAddress(addressId: number, address: Partial<Address>): Observable<AddressResponse> {
    return this.api.put<AddressResponse>('addresses.php', { address_id: addressId, ...address });
  }

  // Удаление адреса
  deleteAddress(addressId: number): Observable<any> {
    return this.api.delete('addresses.php', { address_id: addressId });
  }

  // Оформление заказа
  checkout(checkoutData: CheckoutRequest): Observable<CheckoutResponse> {
    return this.api.post<CheckoutResponse>('checkout.php', checkoutData);
  }

  // Получение истории заказов
  getOrders(): Observable<Order[]> {
    return this.api.get<OrdersResponse>('orders.php').pipe(
      map(response => response.orders)
    );
  }

  // Получение деталей заказа
  getOrderById(orderId: number): Observable<Order> {
    return this.api.get<OrderResponse>('order.php', { id: orderId }).pipe(
      map(response => response.order)
    );
  }

  // Создание адреса по умолчанию
  createDefaultAddress(): Address {
    return {
      address_id: 0,
      country: 'Россия',
      city: '',
      street: '',
      house_number: '',
      apartment: '',
      postal_code: '',
      is_default: true
    };
  }
}