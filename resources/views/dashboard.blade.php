@extends('vista')

@section('title', 'Página de inicio')

@section('content')
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 p-5">
                <div class="stats-card bg-white bg-opacity-90 rounded-lg shadow p-5 flex items-center transition-all duration-300 border border-agua-light">
                    <div class="p-3 rounded-full bg-agua-light text-agua-dark mr-4">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div>
                        <p class="text-agua-medium">Usuarios Totales</p>
                        <h3 class="text-2xl font-bold text-agua-dark">1,248</h3>
                        <p class="text-xs text-agua-dark mt-1"><i class="fas fa-arrow-up"></i> 12% desde ayer</p>
                    </div>
                </div>

                <div class="stats-card bg-white bg-opacity-90 rounded-lg shadow p-5 flex items-center transition-all duration-300 border border-agua-light">
                    <div class="p-3 rounded-full bg-celeste-light text-celeste-dark mr-4">
                        <i class="fas fa-wine-bottle text-xl"></i>
                    </div>
                    <div>
                        <p class="text-agua-medium">Botellas Recicladas</p>
                        <h3 class="text-2xl font-bold text-agua-dark">5,742</h3>
                        <p class="text-xs text-agua-dark mt-1"><i class="fas fa-arrow-up"></i> 24% esta semana</p>
                    </div>
                </div>

                <div class="stats-card bg-white bg-opacity-90 rounded-lg shadow p-5 flex items-center transition-all duration-300 border border-agua-light">
                    <div class="p-3 rounded-full bg-agua-light text-agua-dark mr-4">
                        <i class="fas fa-trophy text-xl"></i>
                    </div>
                    <div>
                        <p class="text-agua-medium">Recompensas Entregadas</p>
                        <h3 class="text-2xl font-bold text-agua-dark">892</h3>
                        <p class="text-xs text-agua-dark mt-1"><i class="fas fa-arrow-up"></i> 8% esta semana</p>
                    </div>
                </div>

                <div class="stats-card bg-white bg-opacity-90 rounded-lg shadow p-5 flex items-center transition-all duration-300 border border-agua-light">
                    <div class="p-3 rounded-full bg-celeste-light text-celeste-dark mr-4">
                        <i class="fas fa-leaf text-xl"></i>
                    </div>
                    <div>
                        <p class="text-agua-medium">CO₂ Ahorrado (kg)</p>
                        <h3 class="text-2xl font-bold text-agua-dark">256</h3>
                        <p class="text-xs text-agua-dark mt-1"><i class="fas fa-arrow-up"></i> 15% esta semana</p>
                    </div>
                </div>
            </div>

            <!-- Charts and Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 p-5">
                <!-- Chart -->
                <div class="bg-white bg-opacity-90 rounded-lg shadow p-5 border border-agua-light">
                    <h3 class="text-lg font-bold mb-5 flex items-center text-agua-dark">
                        <i class="fas fa-chart-line mr-2"></i>
                        Botellas Recicladas por Mes
                    </h3>
                    <div class="h-64 flex items-end space-x-2">
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-full bg-celeste-medium rounded-t hover:bg-agua-dark transition-all" style="height: 60%;"></div>
                            <p class="text-xs mt-2 text-agua-dark">Ene</p>
                        </div>
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-full bg-celeste-medium rounded-t hover:bg-agua-dark transition-all" style="height: 75%;"></div>
                            <p class="text-xs mt-2 text-agua-dark">Feb</p>
                        </div>
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-full bg-celeste-medium rounded-t hover:bg-agua-dark transition-all" style="height: 45%;"></div>
                            <p class="text-xs mt-2 text-agua-dark">Mar</p>
                        </div>
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-full bg-celeste-medium rounded-t hover:bg-agua-dark transition-all" style="height: 80%;"></div>
                            <p class="text-xs mt-2 text-agua-dark">Abr</p>
                        </div>
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-full bg-celeste-medium rounded-t hover:bg-agua-dark transition-all" style="height: 65%;"></div>
                            <p class="text-xs mt-2 text-agua-dark">May</p>
                        </div>
                        <div class="flex-1 flex flex-col items-center">
                            <div class="w-full bg-celeste-medium rounded-t hover:bg-agua-dark transition-all" style="height: 90%;"></div>
                            <p class="text-xs mt-2 text-agua-dark">Jun</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white bg-opacity-90 rounded-lg shadow p-5 border border-agua-light">
                    <h3 class="text-lg font-bold mb-5 flex items-center text-agua-dark">
                        <i class="fas fa-bell mr-2"></i>
                        Actividad Reciente
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="p-2 rounded-full bg-agua-light text-agua-dark mr-3">
                                <i class="fas fa-wine-bottle"></i>
                            </div>
                            <div>
                                <p class="font-medium text-agua-dark">Juan Pérez recicló 5 botellas</p>
                                <p class="text-sm text-agua-medium">Hace 10 minutos</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="p-2 rounded-full bg-celeste-light text-celeste-dark mr-3">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <div>
                                <p class="font-medium text-agua-dark">María García canjeó una recompensa</p>
                                <p class="text-sm text-agua-medium">Hace 45 minutos</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="p-2 rounded-full bg-agua-light text-agua-dark mr-3">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div>
                                <p class="font-medium text-agua-dark">Nuevo usuario registrado: Carlos López</p>
                                <p class="text-sm text-agua-medium">Hace 2 horas</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="p-2 rounded-full bg-celeste-light text-celeste-dark mr-3">
                                <i class="fas fa-leaf"></i>
                            </div>
                            <div>
                                <p class="font-medium text-agua-dark">Se alcanzó el objetivo mensual de reciclaje</p>
                                <p class="text-sm text-agua-medium">Ayer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Sections -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 p-5 pb-10">
                <!-- Top Users -->
                <div class="bg-white bg-opacity-90 rounded-lg shadow p-5 border border-agua-light">
                    <h3 class="text-lg font-bold mb-5 flex items-center text-agua-dark">
                        <i class="fas fa-medal mr-2"></i>
                        Top Usuarios
                    </h3>
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-agua-medium text-sm">
                                <th class="pb-2">Usuario</th>
                                <th class="pb-2">Botellas</th>
                                <th class="pb-2">Puntos</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-agua-light">
                                <td class="py-3 flex items-center text-agua-dark">
                                    <div class="w-8 h-8 rounded-full bg-agua-dark flex items-center justify-center text-white text-xs mr-2">JP</div>
                                    Juan Pérez
                                </td>
                                <td class="py-3">142</td>
                                <td class="py-3">710</td>
                            </tr>
                            <tr class="border-b border-agua-light">
                                <td class="py-3 flex items-center text-agua-dark">
                                    <div class="w-8 h-8 rounded-full bg-celeste-dark flex items-center justify-center text-white text-xs mr-2">MG</div>
                                    María García
                                </td>
                                <td class="py-3">128</td>
                                <td class="py-3">640</td>
                            </tr>
                            <tr class="border-b border-agua-light">
                                <td class="py-3 flex items-center text-agua-dark">
                                    <div class="w-8 h-8 rounded-full bg-agua-medium flex items-center justify-center text-white text-xs mr-2">CL</div>
                                    Carlos López
                                </td>
                                <td class="py-3">115</td>
                                <td class="py-3">575</td>
                            </tr>
                            <tr class="border-b border-agua-light">
                                <td class="py-3 flex items-center text-agua-dark">
                                    <div class="w-8 h-8 rounded-full bg-celeste-medium flex items-center justify-center text-white text-xs mr-2">AR</div>
                                    Ana Rodríguez
                                </td>
                                <td class="py-3">98</td>
                                <td class="py-3">490</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Rewards Distribution -->
                <div class="bg-white bg-opacity-90 rounded-lg shadow p-5 border border-agua-light">
                    <h3 class="text-lg font-bold mb-5 flex items-center text-agua-dark">
                        <i class="fas fa-gift mr-2"></i>
                        Distribución de Recompensas
                    </h3>
                    <div class="flex items-center justify-center">
                        <div class="relative w-40 h-40">
                            <div class="absolute inset-0 rounded-full border-8 border-agua-dark"></div>
                            <div class="absolute inset-0 rounded-full border-8 border-celeste-medium border-opacity-50" style="clip-path: polygon(50% 50%, 50% 0, 100% 0, 100% 100%, 50% 100%);"></div>
                            <div class="absolute inset-0 rounded-full border-8 border-agua-medium border-opacity-50" style="clip-path: polygon(50% 50%, 100% 0, 100% 100%, 0 100%, 0 0);"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <p class="text-xl font-bold text-agua-dark">892</p>
                                    <p class="text-xs text-agua-medium">Total</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 space-y-2">
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-agua-dark rounded mr-2"></div>
                            <span class="text-sm text-agua-dark">Juguetes (45%)</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-celeste-medium rounded mr-2"></div>
                            <span class="text-sm text-agua-dark">Libros (30%)</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-4 h-4 bg-agua-medium rounded mr-2"></div>
                            <span class="text-sm text-agua-dark">Material Escolar (25%)</span>
                        </div>
                    </div>
                </div>
            </div>
@endsection
