@extends('layouts.frontend')

@section('title', 'Contact')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-50 via-white to-indigo-50 border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 py-24 lg:py-32">
        <div class="max-w-3xl">
            <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 mb-6 tracking-tight heading-font">
                Contactez-<span class="gradient-text">nous</span>
            </h1>
            <p class="text-lg text-gray-700 leading-relaxed">
                Nous sommes là pour répondre à toutes vos questions et discuter de votre projet
            </p>
        </div>
    </div>
</section>

<!-- Contact Content -->
<section class="bg-white py-24 lg:py-32">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        @if($page && $page->content)
            <div class="prose prose-lg max-w-none mb-12">
                {!! nl2br(e($page->content)) !!}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
            <!-- Contact Info -->
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-8 heading-font">Informations de Contact</h2>
                <div class="space-y-6 mb-8">
                    <div class="flex items-start premium-card p-6 rounded-xl">
                        <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-envelope text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xs font-semibold text-gray-900 mb-1 uppercase tracking-wide">Email</h3>
                            <p class="text-gray-600 text-sm">contact@smartdigital.com</p>
                            <p class="text-gray-600 text-sm">support@smartdigital.com</p>
                            <p class="text-gray-500 text-xs mt-1">Réponse sous 24h</p>
                        </div>
                    </div>
                    <div class="flex items-start premium-card p-6 rounded-xl">
                        <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-phone text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xs font-semibold text-gray-900 mb-1 uppercase tracking-wide">Téléphone</h3>
                            <p class="text-gray-600 text-sm">+212 5 32 36 34 87 </br> +212 6 35 60 28 66</p>
                            <p class="text-gray-500 text-xs mt-1">Lun-Ven: 9h-18h</p>
                            <p class="text-gray-500 text-xs">Support d'urgence 24/7</p>
                        </div>
                    </div>
                    <div class="flex items-start premium-card p-6 rounded-xl">
                        <div class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-map-marker-alt text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xs font-semibold text-gray-900 mb-1 uppercase tracking-wide">Adresse</h3>
                            <p class="text-gray-600 text-sm">1C LOT RIAD AZZAITOUN R.A.C RTG 2 BUREAU 8</p>
                            <p class="text-gray-600 text-sm">30000 FES, MAROC</p>
                            <p class="text-gray-500 text-xs mt-1">Visites sur rendez-vous</p>
                        </div>
                    </div>
                </div>

                <!-- Business Hours -->
                <div class="premium-card p-6 rounded-xl mb-8">
                    <h3 class="text-sm font-semibold text-gray-900 mb-4 uppercase tracking-wide">Horaires d'ouverture</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <div class="flex justify-between">
                            <span>Lundi - Vendredi</span>
                            <span class="font-semibold">9h00 - 18h00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Samedi</span>
                            <span class="font-semibold">10h00 - 14h00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Dimanche</span>
                            <span class="font-semibold text-gray-400">Fermé</span>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div>
                    <h3 class="text-xs font-semibold text-gray-900 mb-4 uppercase tracking-wide">Suivez-nous</h3>
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 rounded-xl flex items-center justify-center text-white transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fab fa-linkedin-in text-xs"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gradient-to-br from-sky-500 to-sky-600 hover:from-sky-600 hover:to-sky-700 rounded-xl flex items-center justify-center text-white transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fab fa-twitter text-xs"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gradient-to-br from-gray-800 to-gray-900 hover:from-gray-900 hover:to-black rounded-xl flex items-center justify-center text-white transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fab fa-github text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div>
                <div class="premium-card rounded-xl p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6 heading-font">Envoyez-nous un message</h2>
                    <p class="text-sm text-gray-600 mb-6">Remplissez le formulaire ci-dessous et notre équipe vous répondra dans les plus brefs délais.</p>
                    <form action="#" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nom complet *</label>
                            <input type="text" id="name" name="name" required 
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-white text-sm">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
                            <input type="email" id="email" name="email" required 
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-white text-sm">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Téléphone (optionnel)</label>
                            <input type="tel" id="phone" name="phone" 
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-white text-sm">
                        </div>
                        <div>
                            <label for="company" class="block text-sm font-semibold text-gray-700 mb-2">Entreprise (optionnel)</label>
                            <input type="text" id="company" name="company" 
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-white text-sm">
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">Sujet *</label>
                            <select id="subject" name="subject" required 
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 bg-white text-sm">
                                <option value="">Sélectionnez un sujet</option>
                                <option value="devis">Demande de devis</option>
                                <option value="support">Support technique</option>
                                <option value="partenariat">Partenariat</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">Message *</label>
                            <textarea id="message" name="message" rows="6" required 
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 resize-none bg-white text-sm"
                                placeholder="Décrivez votre projet ou votre demande..."></textarea>
                        </div>
                        <div class="flex items-start">
                            <input type="checkbox" id="privacy" name="privacy" required 
                                class="mt-1 w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                            <label for="privacy" class="ml-2 text-xs text-gray-600">
                                J'accepte que mes données soient utilisées pour me recontacter conformément à la <a href="#" class="text-blue-600 hover:underline">politique de confidentialité</a> *
                            </label>
                        </div>
                        <button type="submit" class="w-full accent-gradient text-white px-6 py-4 rounded-lg font-semibold hover:shadow-xl transition-all duration-300 transform hover:scale-105 text-sm">
                            <i class="fas fa-paper-plane mr-2 text-xs"></i>Envoyer le message
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="premium-card p-6 rounded-xl text-center">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-clock text-blue-600 text-xl"></i>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Réponse Rapide</h3>
                <p class="text-gray-600 text-sm">Nous répondons à toutes les demandes sous 24 heures ouvrées</p>
            </div>
            <div class="premium-card p-6 rounded-xl text-center">
                <div class="w-12 h-12 bg-emerald-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-comments text-emerald-600 text-xl"></i>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Consultation Gratuite</h3>
                <p class="text-gray-600 text-sm">Première consultation gratuite pour discuter de votre projet</p>
            </div>
            <div class="premium-card p-6 rounded-xl text-center">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-handshake text-purple-600 text-xl"></i>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-2">Accompagnement</h3>
                <p class="text-gray-600 text-sm">Suivi personnalisé tout au long de votre projet</p>
            </div>
        </div>
    </div>
</section>
@endsection
