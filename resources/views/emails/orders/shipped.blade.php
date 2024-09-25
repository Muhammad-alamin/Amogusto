@component('mail::message')
# Bestellung Versandt

Sehr geehrte/r,

Wir freuen uns, Ihnen mitzuteilen, dass Ihre Bestellung (ID: {{ $order->order_id }}) versandt wurde.

Vielen Dank, dass Sie bei uns eingekauft haben.

Mit freundlichen Grüßen,<br>
Amogusto
@endcomponent

