import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { RouterModule } from '@angular/router';
import { OrdersService } from '../../core/services/orders.service';
import { Address } from '../../models/order.model';
import { HeaderComponent } from '../../components/header/header.component';
import { FooterComponent } from '../../components/footer/footer.component';

@Component({
  selector: 'app-addresses',
  standalone: true,
  imports: [CommonModule, FormsModule, RouterModule, HeaderComponent, FooterComponent],
  templateUrl: './addresses.component.html',
  styleUrls: ['./addresses.component.css']
})
export class AddressesComponent implements OnInit {
  addresses: Address[] = [];
  loading = false;
  errorMessage = '';
  
  // Для добавления/редактирования адреса
  showAddressForm = false;
  editMode = false;
  currentAddress: Address = this.createEmptyAddress();
  formError = '';

  constructor(private ordersService: OrdersService) {}

  ngOnInit(): void {
    this.loadAddresses();
  }

  loadAddresses(): void {
    this.loading = true;
    this.ordersService.getAddresses().subscribe({
      next: (addresses) => {
        this.addresses = addresses;
        this.loading = false;
      },
      error: (error) => {
        this.errorMessage = 'Ошибка при загрузке адресов';
        this.loading = false;
        console.error(error);
      }
    });
  }

  createEmptyAddress(): Address {
    return {
      address_id: 0,
      country: 'Россия',
      city: '',
      street: '',
      house_number: '',
      apartment: '',
      postal_code: '',
      is_default: false
    };
  }

  showAddForm(): void {
    this.currentAddress = this.createEmptyAddress();
    this.editMode = false;
    this.showAddressForm = true;
    this.formError = '';
  }

  showEditForm(address: Address): void {
    this.currentAddress = { ...address };
    this.editMode = true;
    this.showAddressForm = true;
    this.formError = '';
  }

  cancelForm(): void {
    this.showAddressForm = false;
    this.currentAddress = this.createEmptyAddress();
    this.formError = '';
  }

  saveAddress(): void {
    // Валидация
    if (!this.currentAddress.country || !this.currentAddress.city || 
        !this.currentAddress.street || !this.currentAddress.house_number) {
      this.formError = 'Пожалуйста, заполните все обязательные поля';
      return;
    }

    this.loading = true;
    
    if (this.editMode) {
      // Редактирование существующего адреса
      this.ordersService.updateAddress(this.currentAddress.address_id, this.currentAddress).subscribe({
        next: (response) => {
          if (response.success) {
            this.loadAddresses();
            this.cancelForm();
          } else {
            this.formError = 'Ошибка при обновлении адреса';
          }
          this.loading = false;
        },
        error: (error) => {
          this.formError = 'Ошибка при обновлении адреса';
          this.loading = false;
          console.error(error);
        }
      });
    } else {
      // Добавление нового адреса
      const { address_id, ...addressData } = this.currentAddress;
      this.ordersService.addAddress(addressData).subscribe({
        next: (response) => {
          if (response.success) {
            this.loadAddresses();
            this.cancelForm();
          } else {
            this.formError = 'Ошибка при добавлении адреса';
          }
          this.loading = false;
        },
        error: (error) => {
          this.formError = 'Ошибка при добавлении адреса';
          this.loading = false;
          console.error(error);
        }
      });
    }
  }

  deleteAddress(addressId: number): void {
    if (confirm('Вы уверены, что хотите удалить этот адрес?')) {
      this.loading = true;
      this.ordersService.deleteAddress(addressId).subscribe({
        next: () => {
          this.loadAddresses();
          this.loading = false;
        },
        error: (error) => {
          this.errorMessage = 'Ошибка при удалении адреса';
          this.loading = false;
          console.error(error);
        }
      });
    }
  }

  setDefaultAddress(addressId: number): void {
    this.loading = true;
    this.ordersService.updateAddress(addressId, { is_default: true }).subscribe({
      next: (response) => {
        if (response.success) {
          this.loadAddresses();
        } else {
          this.errorMessage ='Ошибка при установке адреса по умолчанию';
        }
        this.loading = false;
      },
      error: (error) => {
        this.errorMessage = 'Ошибка при установке адреса по умолчанию';
        this.loading = false;
        console.error(error);
      }
    });
  }
}