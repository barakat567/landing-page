export async function handleContactFormSubmission(form: HTMLFormElement) {
  form.addEventListener('submit', async (e) => {
    e.preventDefault()
    const formData = new FormData(form)
    const data = {
      name: formData.get('name'),
      email: formData.get('email'),
      phone: formData.get('phone'),
      message: formData.get('message')
    }

    try {
      const response = await fetch('http://localhost:8000/api/contact', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        },
        body: JSON.stringify(data)
      })

      const result = await response.json()
      if (result.success) {
        alert('تم إرسال رسالتك بنجاح!')
        form.reset()
      } else {
        alert('حدث خطأ: ' + (result.message || 'يرجى المحاولة مرة أخرى'))
      }
    } catch (error) {
      console.error('Error submitting form:', error)
      alert('حدث خطأ في إرسال الرسالة. يرجى المحاولة مرة أخرى.')
    }
  })
}