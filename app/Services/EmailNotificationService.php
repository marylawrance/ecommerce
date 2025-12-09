<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailNotificationService
{
    /**
     * Send order confirmation email
     */
    public function sendOrderConfirmation(Order $order)
    {
        try {
            $user = $order->user;
            
            Mail::raw("Order Confirmation\n\nYour order {$order->order_number} has been confirmed.\nTotal: ₱" . number_format($order->total ?? 0, 2) . "\n\nThank you for shopping with SmartShopPH!", function($message) use ($user, $order) {
                $message->to($user->email)
                       ->subject('Order Confirmation - SmartShopPH')
                       ->from(config('mail.from.address', 'noreply@smartsph.com'));
            });
            
            Log::info('Order confirmation email sent', [
                'order_id' => $order->id,
                'user_email' => $user->email
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send order confirmation email', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send order status update email
     */
    public function sendOrderStatusUpdate(Order $order, $oldStatus, $newStatus)
    {
        try {
            $user = $order->user;
            
            Mail::raw("Order Status Update\n\nYour order {$order->order_number} status has been updated:\nFrom: {$oldStatus}\nTo: {$newStatus}\n\nThank you for shopping with SmartShopPH!", function($message) use ($user, $order) {
                $message->to($user->email)
                       ->subject("Order Status Update - {$order->order_number}")
                       ->from(config('mail.from.address', 'noreply@smartsph.com'));
            });
            
            Log::info('Order status update email sent', [
                'order_id' => $order->id,
                'user_email' => $user->email,
                'old_status' => $oldStatus,
                'new_status' => $newStatus
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send order status update email', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send payment confirmation email
     */
    public function sendPaymentConfirmation(Order $order)
    {
        try {
            $user = $order->user;
            
            Mail::raw("Payment Confirmation\n\nYour payment for order {$order->order_number} has been confirmed.\nAmount: ₱" . number_format($order->total ?? 0, 2) . "\n\nThank you for your payment!", function($message) use ($user, $order) {
                $message->to($user->email)
                       ->subject("Payment Confirmation - {$order->order_number}")
                       ->from(config('mail.from.address', 'noreply@smartsph.com'));
            });
            
            Log::info('Payment confirmation email sent', [
                'order_id' => $order->id,
                'user_email' => $user->email
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send payment confirmation email', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send welcome email to new users
     */
    public function sendWelcomeEmail(User $user)
    {
        try {
            Mail::raw("Welcome to SmartShopPH!\n\nHello {$user->name},\n\nWelcome to SmartShopPH! We're excited to have you as our customer.\n\nStart exploring our products and enjoy shopping with us!\n\nBest regards,\nSmartShopPH Team", function($message) use ($user) {
                $message->to($user->email)
                       ->subject('Welcome to SmartShopPH!')
                       ->from(config('mail.from.address', 'noreply@smartsph.com'));
            });
            
            Log::info('Welcome email sent', [
                'user_id' => $user->id,
                'user_email' => $user->email
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send welcome email', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send admin notification email
     */
    public function sendAdminNotification($subject, $message, $data = [])
    {
        try {
            // Send to admin email
            $adminEmail = config('mail.admin_email', 'admin@smartsph.com');
            
            Mail::raw("Admin Notification\n\n{$subject}\n\n{$message}\n\nData: " . json_encode($data), function($message) use ($adminEmail, $subject) {
                $message->to($adminEmail)
                       ->subject("Admin Alert: {$subject}")
                       ->from(config('mail.from.address', 'noreply@smartsph.com'));
            });
            
            Log::info('Admin notification email sent', [
                'subject' => $subject,
                'admin_email' => $adminEmail
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send admin notification email', [
                'subject' => $subject,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Send bulk email to multiple users
     */
    public function sendBulkEmail($emails, $subject, $view, $data = [])
    {
        try {
            foreach ($emails as $email) {
                Mail::raw("Bulk Email\n\nSubject: {$subject}\n\nMessage: {$view}", function($message) use ($email, $subject) {
                    $message->to($email)
                           ->subject($subject)
                           ->from(config('mail.from.address', 'noreply@smartsph.com'));
                });
            }
            
            Log::info('Bulk email sent', [
                'count' => count($emails),
                'subject' => $subject
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send bulk email', [
                'count' => count($emails),
                'subject' => $subject,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}