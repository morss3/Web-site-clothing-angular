// import { Injectable } from '@angular/core';
// import { HttpInterceptor, HttpRequest, HttpHandler, HttpEvent, HttpErrorResponse } from '@angular/common/http';
// import { Observable, throwError } from 'rxjs';
// import { catchError } from 'rxjs/operators';
// import { Router } from '@angular/router';
// import { AuthService } from '../services/auth.service';

// @Injectable()
// export class AuthInterceptor implements HttpInterceptor {
  
//   constructor(
//     private authService: AuthService,
//     private router: Router
//   ) {}

//   intercept(req: HttpRequest<any>, next: HttpHandler): Observable<HttpEvent<any>> {
//     // Клонируем запрос и добавляем заголовки
//     const clonedRequest = req.clone({
//       withCredentials: true, // Убедимся, что withCredentials установлен
//       headers: req.headers
//         .set('Content-Type', 'application/json')
//         .set('Accept', 'application/json')
//     });

//     return next.handle(clonedRequest).pipe(
//       catchError((error: HttpErrorResponse) => {
//         // Обработка ошибок авторизации
//         if (error.status === 401) {
//           this.authService.logout();
//           this.router.navigate(['/login']);
//         }
        
//         // Обработка других ошибок
//         let errorMessage = 'Произошла ошибка';
//         if (error.error instanceof ErrorEvent) {
//           // Клиентская ошибка
//           errorMessage = error.error.message;
//         } else {
//           // Серверная ошибка
//           if (error.error && error.error.error) {
//             errorMessage = error.error.error;
//           } else if (error.statusText) {
//             errorMessage = error.statusText;
//           }
//         }
        
//         return throwError(() => new Error(errorMessage));
//       })
//     );
//   }
// }
import { Injectable, Injector } from '@angular/core';
import { HttpInterceptor, HttpRequest, HttpHandler, HttpEvent, HttpErrorResponse } from '@angular/common/http';
import { Observable, throwError } from 'rxjs';
import { catchError } from 'rxjs/operators';
import { Router } from '@angular/router';
import { AuthService } from '../services/auth.service';

@Injectable()
export class AuthInterceptor implements HttpInterceptor {
  
  constructor(
    private injector: Injector, // ← внедряем Injector, а не AuthService
    private router: Router
  ) {}

  intercept(req: HttpRequest<any>, next: HttpHandler): Observable<HttpEvent<any>> {
    // Клонируем запрос и добавляем заголовки
    const clonedRequest = req.clone({
      withCredentials: true,
      headers: req.headers
        .set('Content-Type', 'application/json')
        .set('Accept', 'application/json')
    });

    return next.handle(clonedRequest).pipe(
      catchError((error: HttpErrorResponse) => {
        if (error.status === 401) {
          // Лениво получаем AuthService
          const authService = this.injector.get(AuthService);
          authService.logout();
          this.router.navigate(['/login']);
        }

        let errorMessage = 'Произошла ошибка';
        if (error.error instanceof ErrorEvent) {
          errorMessage = error.error.message;
        } else {
          if (error.error?.error) {
            errorMessage = error.error.error;
          } else if (error.statusText) {
            errorMessage = error.statusText;
          }
        }

        return throwError(() => new Error(errorMessage));
      })
    );
  }
}