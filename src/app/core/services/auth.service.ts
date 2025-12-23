// import { Injectable, inject } from '@angular/core';
// import { BehaviorSubject, Observable } from 'rxjs';
// import { map, tap } from 'rxjs/operators';
// import { Router } from '@angular/router';
// import { ApiService } from './api.service';
// import { User, LoginRequest, RegisterRequest, AuthResponse, AuthCheckResponse } from '../../models/auth.model';

// @Injectable({
//   providedIn: 'root'
// })
// export class AuthService {
//   private api = inject(ApiService);
//   private router = inject(Router);
  
//   private currentUserSubject = new BehaviorSubject<User | null>(null);
//   public currentUser$ = this.currentUserSubject.asObservable();
  
//   private isAuthenticatedSubject = new BehaviorSubject<boolean>(false);
//   public isAuthenticated$ = this.isAuthenticatedSubject.asObservable();

//   constructor() {
//     // Проверяем авторизацию при инициализации
//     this.checkAuth();
//   }

//   // Регистрация
//   register(userData: RegisterRequest): Observable<AuthResponse> {
//     return this.api.post<AuthResponse>('auth/register.php', userData).pipe(
//       tap(response => {
//         if (response.success && response.customer) {
//           this.setUser(response.customer);
//         }
//       })
//     );
//   }

//   // Вход
//   login(credentials: LoginRequest): Observable<AuthResponse> {
//     return this.api.post<AuthResponse>('auth/login.php', credentials).pipe(
//       tap(response => {
//         if (response.success && response.customer) {
//           this.setUser(response.customer);
//         }
//       })
//     );
//   }

//   // Выход
//   logout(): void {
//     this.api.post('auth/logout.php', {}).subscribe({
//       next: () => {
//         this.clearUser();
//         this.router.navigate(['/login']);
//       },
//       error: () => {
//         this.clearUser();
//         this.router.navigate(['/login']);
//       }
//     });
//   }

//   // Проверка авторизации
//   checkAuth(): void {
//     this.api.get<AuthCheckResponse>('auth/me.php').subscribe({
//       next: (response) => {
//         if (response.success && response.isLoggedIn && response.customer) {
//           this.setUser(response.customer);
//         } else {
//           this.clearUser();
//         }
//       },
//       error: () => {
//         this.clearUser();
//       }
//     });
//   }

//   // Получение данных текущего пользователя
//   getCurrentUser(): Observable<User | null> {
//     return this.api.get<AuthCheckResponse>('auth/me.php').pipe(
//       map(response => {
//         if (response.success && response.isLoggedIn && response.customer) {
//           this.setUser(response.customer);
//           return response.customer;
//         }
//         this.clearUser();
//         return null;
//       })
//     );
//   }

//   // Проверка авторизации (синхронно)
//   isLoggedIn(): boolean {
//     return this.isAuthenticatedSubject.value;
//   }

//   // Получение текущего пользователя (синхронно)
//   getCurrentUserSync(): User | null {
//     return this.currentUserSubject.value;
//   }

//   // Вспомогательные методы
//   private setUser(user: User): void {
//     this.currentUserSubject.next(user);
//     this.isAuthenticatedSubject.next(true);
//     localStorage.setItem('currentUser', JSON.stringify(user));
//   }

//   private clearUser(): void {
//     this.currentUserSubject.next(null);
//     this.isAuthenticatedSubject.next(false);
//     localStorage.removeItem('currentUser');
//   }

//   // Восстановление пользователя из localStorage
//   restoreUserFromStorage(): void {
//     const userStr = localStorage.getItem('currentUser');
//     if (userStr) {
//       try {
//         const user = JSON.parse(userStr);
//         this.currentUserSubject.next(user);
//         this.isAuthenticatedSubject.next(true);
//       } catch {
//         this.clearUser();
//       }
//     }
//   }
// }

import { Injectable, inject } from '@angular/core';
import { BehaviorSubject, Observable, throwError } from 'rxjs';
import { map, tap, catchError } from 'rxjs/operators';
import { Router } from '@angular/router';
import { ApiService } from './api.service';
import { User, LoginRequest, RegisterRequest, AuthResponse, AuthCheckResponse } from '../../models/auth.model';
import { CartService } from './cart.service';

@Injectable({
  providedIn: 'root'
})
export class AuthService {
  private api = inject(ApiService);
  private router = inject(Router);
  private cartService = inject(CartService); 
  
  private currentUserSubject = new BehaviorSubject<User | null>(null);
  public currentUser$ = this.currentUserSubject.asObservable();
  
  private isAuthenticatedSubject = new BehaviorSubject<boolean>(false);
  public isAuthenticated$ = this.isAuthenticatedSubject.asObservable();

  constructor() {
    // Восстанавливаем пользователя из localStorage при инициализации
    this.restoreUserFromStorage();
    // Проверяем авторизацию на сервере
    this.checkAuth();
  }

  // Регистрация
  // register(userData: RegisterRequest): Observable<AuthResponse> {
  //   return this.api.post<AuthResponse>('auth/register.php', userData).pipe(
  //     tap(response => {
  //       if (response.success && response.customer) {
  //         this.setUser(response.customer);
  //       }
  //     })
  //   );
  // }
  register(userData: RegisterRequest): Observable<AuthResponse> {
    return this.api.post<AuthResponse>('auth/register.php', userData).pipe(
      tap(response => {
        if (response.success && response.customer) {
          this.setUser(response.customer);
          // Обновляем корзину после регистрации
          setTimeout(() => {
            this.cartService.loadCart();
          }, 100);
        }
      })
    );
  }
  // Вход
  // login(credentials: LoginRequest): Observable<AuthResponse> {
  //   return this.api.post<AuthResponse>('auth/login.php', credentials).pipe(
  //     tap(response => {
  //       if (response.success && response.customer) {
  //         this.setUser(response.customer);
  //       }
  //     })
  //   );
  // }
  login(credentials: LoginRequest): Observable<AuthResponse> {
    return this.api.post<AuthResponse>('auth/login.php', credentials).pipe(
      tap(response => {
        if (response.success && response.customer) {
          this.setUser(response.customer);
          // Обновляем корзину после входа
          setTimeout(() => {
            this.cartService.loadCart();
          }, 100);
        }
      })
    );
  }
  // Выход
  // logout(): void {
  //   this.api.post('auth/logout.php', {}).subscribe({
  //     next: () => {
  //       this.clearUser();
  //       this.router.navigate(['/login']);
  //     },
  //     error: () => {
  //       this.clearUser();
  //       this.router.navigate(['/login']);
  //     }
  //   });
  // }

  // Проверка авторизации
  checkAuth(): void {
    this.api.get<AuthCheckResponse>('auth/me.php').subscribe({
      next: (response) => {
        if (response.success && response.isLoggedIn && response.customer) {
          this.setUser(response.customer);
        } else {
          this.clearUser();
        }
      },
      error: () => {
        this.clearUser();
      }
    });
  }

  // Получение данных текущего пользователя
  getCurrentUser(): Observable<User | null> {
    return this.api.get<AuthCheckResponse>('auth/me.php').pipe(
      map(response => {
        if (response.success && response.isLoggedIn && response.customer) {
          this.setUser(response.customer);
          return response.customer;
        }
        this.clearUser();
        return null;
      }),
      catchError(() => {
        this.clearUser();
        return [null];
      })
    );
  }

  // Проверка авторизации (синхронно)
  isLoggedIn(): boolean {
    return this.isAuthenticatedSubject.value;
  }

  // Получение текущего пользователя (синхронно)
  getCurrentUserSync(): User | null {
    return this.currentUserSubject.value;
  }

  // Вспомогательные методы
  private setUser(user: User): void {
    this.currentUserSubject.next(user);
    this.isAuthenticatedSubject.next(true);
    localStorage.setItem('currentUser', JSON.stringify(user));
  }

  // private clearUser(): void {
  //   this.currentUserSubject.next(null);
  //   this.isAuthenticatedSubject.next(false);
  //   localStorage.removeItem('currentUser');
  // }

  // Восстановление пользователя из localStorage
  private restoreUserFromStorage(): void {
    const userStr = localStorage.getItem('currentUser');
    if (userStr) {
      try {
        const user = JSON.parse(userStr);
        this.currentUserSubject.next(user);
        this.isAuthenticatedSubject.next(true);
      } catch {
        this.clearUser();
      }
    }
  }
  // Выход
  // logout(): Observable<any> {
  //   // Сначала делаем запрос на выход
  //   return this.api.post('auth/logout.php', {}).pipe(
  //     tap(() => {
  //       // Очищаем данные пользователя
  //       this.clearUser();
  //       // Инициализируем гостевую корзину
  //       this.initGuestCart();
  //       // Перенаправляем на страницу входа
  //       this.router.navigate(['/login']);
  //     }),
  //     catchError((error) => {
  //       // Даже если запрос не удался, очищаем локальные данные
  //       this.clearUser();
  //       this.initGuestCart();
  //       this.router.navigate(['/login']);
  //       return throwError(() => error);
  //     })
  //   );
  // }

  logout(): void {
    this.api.post('auth/logout.php', {}).subscribe({
      next: () => {
        this.performLogout();
      },
      error: () => {
        this.performLogout();
      }
    });
  }

  // Выполнение выхода
  private performLogout(): void {
    // Очищаем данные пользователя
    this.currentUserSubject.next(null);
    this.isAuthenticatedSubject.next(false);
    localStorage.removeItem('currentUser');
    
    // Сбрасываем корзину
    this.cartService.resetCart();
    
    // Перенаправляем на страницу входа
    this.router.navigate(['/login']);
  }
  // Инициализация гостевой корзины
  private initGuestCart(): void {
    // Принудительно создаем новую сессию для гостя
    this.api.get('cart/count.php').subscribe({
      error: () => {
        // Игнорируем ошибки - корзина создастся при первом обращении
      }
    });
  }

  // Обновляем метод clearUser
  private clearUser(): void {
    this.currentUserSubject.next(null);
    this.isAuthenticatedSubject.next(false);
    localStorage.removeItem('currentUser');
    sessionStorage.removeItem('currentUser'); // Очищаем sessionStorage тоже
  }
}