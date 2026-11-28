from django.shortcuts import render
from django.http import JsonResponse
from .forms import ContactMessageForm

def contact_view(request):
    if request.method == 'POST':
        form = ContactMessageForm(request.POST)
        if form.is_valid():
            form.save()
            return JsonResponse({'success': True, 'message': 'Thank you for contacting us!'})
        else:
            return JsonResponse({'success': False, 'errors': form.errors})
    else:
        form = ContactMessageForm()
    return render(request, 'contact.html', {'form': form})
